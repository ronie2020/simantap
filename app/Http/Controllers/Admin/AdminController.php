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
use App\Services\PoinCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function siswaIndex(): View
    {
        $siswaList = User::role('siswa')
            ->withCount('pengajuanPrestasi')
            ->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->paginate(20);

        return view('admin.siswa', compact('siswaList'));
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
}
