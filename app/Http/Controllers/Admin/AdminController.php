<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SimtRekapExport;
use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\LogKurasi;
use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Models\SinkronSimt;
use App\Models\User;
use App\Notifications\StatusPrestasiNotification;
use App\Services\PoinCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminController extends Controller
{
    public function ajangIndex(): View
    {
        $ajangList = MasterAjang::with('creator')
            ->withCount('pengajuanPrestasi')
            ->orderBy('is_verified')
            ->latest()
            ->paginate(15);

        $bidangList = PoinCalculator::BIDANG_LIST;
        $tingkatList = PoinCalculator::TINGKAT_LIST;

        return view('admin.ajang', compact('ajangList', 'bidangList', 'tingkatList'));
    }

    public function ajangStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ajang' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:255'],
            'bidang' => ['required', Rule::in(PoinCalculator::BIDANG_LIST)],
            'tingkat' => ['required', Rule::in(PoinCalculator::TINGKAT_LIST)],
        ]);

        MasterAjang::create(array_merge($validated, [
            'is_verified' => true,
            'created_by' => $request->user()->id,
        ]));

        return back()->with('status', 'Master ajang resmi berhasil ditambahkan.');
    }

    public function ajangVerify(MasterAjang $ajang): RedirectResponse
    {
        $ajang->update(['is_verified' => ! $ajang->is_verified]);

        return back()->with('status', 'Status verifikasi ajang diperbarui.');
    }

    public function simtIndex(Request $request): View
    {
        $filter = $request->input('status', '');

        $query = PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt'])
            ->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI);

        if ($filter === 'belum_sinkron') {
            $query->where(function ($q) {
                $q->whereDoesntHave('sinkronSimt')
                    ->orWhereHas('sinkronSimt', fn ($s) => $s->where('status_nasional', 'belum_sinkron'));
            });
        } elseif ($filter !== '') {
            $query->whereHas('sinkronSimt', fn ($s) => $s->where('status_nasional', $filter));
        }

        $daftar = $query->latest('tanggal_sertifikat')->paginate(15)->withQueryString();

        return view('admin.simt', compact('daftar', 'filter'));
    }

    public function simtUpdate(Request $request, PengajuanPrestasi $prestasi): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_registrasi_kr' => ['nullable', 'string', 'max:100'],
            'status_nasional' => ['required', 'in:belum_sinkron,proses,terdaftar,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        SinkronSimt::updateOrCreate(
            ['pengajuan_id' => $prestasi->id],
            [
                'nomor_registrasi_kr' => $validated['nomor_registrasi_kr'] ?: null,
                'status_nasional' => $validated['status_nasional'],
                'tanggal_sinkron' => $validated['status_nasional'] === 'terdaftar' ? now() : null,
                'operator_id' => $request->user()->id,
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        if (
            $validated['status_nasional'] === 'terdaftar'
            && ($prestasi->kategori_kurasi === PengajuanPrestasi::KURASI_SEKOLAH || empty($prestasi->kategori_kurasi))
        ) {
            $prestasi->update([
                'kategori_kurasi' => PengajuanPrestasi::KURASI_PUSPRESNAS,
            ]);

            LogKurasi::create([
                'pengajuan_id' => $prestasi->id,
                'kurator_id' => $request->user()->id,
                'status_aksi' => 'terkurasi_puspresnas',
                'catatan' => 'Status kurasi otomatis berubah dari Terkurasi Sekolah menjadi Terkurasi Puspresnas setelah terdaftar di SIMT.',
            ]);

            $prestasi->loadMissing(['user', 'anggotaUsers']);
            $recipients = collect([$prestasi->user])->merge($prestasi->anggotaUsers)->filter()->unique('id');
            Notification::send($recipients, new StatusPrestasiNotification(
                $prestasi,
                'Status Naik ke Terkurasi Puspresnas',
                "Prestasi {$prestasi->cabang_lomba} ({$prestasi->kode_tiket}) telah terdaftar di SIMT dan berstatus Terkurasi Puspresnas.",
                'terkurasi_puspresnas',
                route('siswa.prestasi.show', $prestasi)
            ));
        }

        return back()->with('status', "Status SIMT untuk tiket {$prestasi->kode_tiket} berhasil diperbarui.");
    }

    public function simtExport(): BinaryFileResponse
    {
        return Excel::download(
            new SimtRekapExport,
            'Rekap-SIMT-SIMANTAP-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function siswaIndex(Request $request): View
    {
        $roleFilter = trim((string) $request->input('role', ''));
        $q = trim((string) $request->input('q', ''));

        $query = User::with('roles')->withCount('pengajuanPrestasi');

        if ($roleFilter !== '' && in_array($roleFilter, ['siswa', 'pembina', 'kurator', 'admin'], true)) {
            $query->role($roleFilter);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nomor_induk', 'like', "%{$q}%")
                    ->orWhere('kelas', 'like', "%{$q}%");
            });
        }

        $siswaList = $query->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->paginate(20)
            ->withQueryString();

        $bidangList = PoinCalculator::BIDANG_LIST;

        return view('admin.siswa', compact('siswaList', 'roleFilter', 'q', 'bidangList'));
    }

    public function siswaImport(Request $request): RedirectResponse
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new SiswaImport;
        Excel::import($import, $request->file('file_excel'));

        return back()->with(
            'status',
            "Impor selesai: {$import->imported} akun siswa baru dibuat, {$import->skipped} baris diperbarui/dilewati."
        );
    }

    public function userStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_induk' => ['required', 'string', 'max:30', 'unique:users,nomor_induk'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['siswa', 'pembina', 'kurator', 'admin'])],
            'kelas' => ['nullable', 'string', 'max:20'],
            'bidang_minat' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $user = User::create([
            'nomor_induk' => $validated['nomor_induk'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'kelas' => ($validated['kelas'] ?? null) ?: null,
            'bidang_minat' => ($validated['bidang_minat'] ?? null) ?: null,
            'email' => ($validated['email'] ?? null) ?: null,
            'password' => Hash::make(($validated['password'] ?? null) ?: $validated['nomor_induk']),
        ]);

        $user->syncRoles([$validated['role']]);

        return back()->with('status', "Akun {$user->nama_lengkap} ({$validated['role']}) berhasil ditambahkan.");
    }

    public function userUpdate(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('users', 'nomor_induk')->ignore($user->id)],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['siswa', 'pembina', 'kurator', 'admin'])],
            'kelas' => ['nullable', 'string', 'max:20'],
            'bidang_minat' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $payload = [
            'nomor_induk' => $validated['nomor_induk'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'kelas' => ($validated['kelas'] ?? null) ?: null,
            'bidang_minat' => ($validated['bidang_minat'] ?? null) ?: null,
            'email' => ($validated['email'] ?? null) ?: null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        if ($user->id !== $request->user()->id) {
            $user->syncRoles([$validated['role']]);
        }

        return back()->with('status', "Data akun {$user->nama_lengkap} berhasil diperbarui.");
    }

    public function userDestroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $nama = $user->nama_lengkap;
        $user->delete();

        return back()->with('status', "Akun {$nama} berhasil dihapus.");
    }
}
