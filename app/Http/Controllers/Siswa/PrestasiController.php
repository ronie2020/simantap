<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LogKurasi;
use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Services\PoinCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PrestasiController extends Controller
{
    public function index(Request $request): View
    {
        $prestasi = $request->user()
            ->pengajuanPrestasi()
            ->with(['ajang', 'sinkronSimt'])
            ->latest()
            ->paginate(10);

        return view('siswa.prestasi.index', compact('prestasi'));
    }

    public function create(): View
    {
        $ajangList = MasterAjang::where('is_verified', true)->orderBy('nama_ajang')->get();

        return view('siswa.prestasi.create', array_merge(
            ['ajangList' => $ajangList],
            $this->formOptions()
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = array_merge([
            'ajang_mode' => ['required', 'in:pilih,baru'],
            'file_sertifikat' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'file_sk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'foto_kegiatan' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], $this->prestasiDetailRules());

        if ($request->input('ajang_mode') === 'baru') {
            $rules['nama_ajang_baru'] = ['required', 'string', 'max:255'];
            $rules['penyelenggara_baru'] = ['required', 'string', 'max:255'];
        } else {
            $rules['ajang_id'] = ['required', 'exists:master_ajang,id'];
        }

        $validated = $request->validate($rules, $this->validationMessages());

        if ($validated['ajang_mode'] === 'baru') {
            $ajang = MasterAjang::create([
                'nama_ajang' => $validated['nama_ajang_baru'],
                'penyelenggara' => $validated['penyelenggara_baru'],
                'bidang' => $validated['rumpun_talenta'],
                'tingkat' => $validated['tingkat_prestasi'],
                'is_verified' => false,
                'created_by' => $user->id,
            ]);
        } else {
            $ajang = MasterAjang::findOrFail($validated['ajang_id']);
        }

        $sertifikatPath = $request->file('file_sertifikat')->store('sertifikat', 'public');
        $skPath = $request->hasFile('file_sk') ? $request->file('file_sk')->store('sk', 'public') : null;
        $fotoPath = $request->hasFile('foto_kegiatan') ? $request->file('foto_kegiatan')->store('foto_kegiatan', 'public') : null;

        $capaianFinal = $this->resolveCapaian($validated);
        [$ketuaTim, $anggotaTim] = $this->normalizeTeamData($validated);
        $poinEstimasi = PoinCalculator::hitung($validated['tingkat_prestasi'], $capaianFinal);

        $pengajuan = PengajuanPrestasi::create([
            'kode_tiket' => PengajuanPrestasi::generateKodeTiket(),
            'user_id' => $user->id,
            'ajang_id' => $ajang->id,
            'cabang_lomba' => $validated['cabang_lomba'],
            'rumpun_talenta' => $validated['rumpun_talenta'],
            'kategori_kurasi' => $validated['kategori_kurasi'],
            'jenis_ajang' => $validated['jenis_ajang'],
            'tingkat_prestasi' => $validated['tingkat_prestasi'],
            'pembagian_lomba' => $validated['pembagian_lomba'],
            'capaian' => $capaianFinal,
            'kepesertaan' => $validated['kepesertaan'],
            'ketua_tim' => $ketuaTim,
            'anggota_tim' => $anggotaTim,
            'tanggal_sertifikat' => $validated['tanggal_sertifikat'],
            'file_sertifikat' => $sertifikatPath,
            'file_sk' => $skPath,
            'foto_kegiatan' => $fotoPath,
            'poin' => $poinEstimasi,
            'status_kurasi' => PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
        ]);

        LogKurasi::create([
            'pengajuan_id' => $pengajuan->id,
            'kurator_id' => $user->id,
            'status_aksi' => 'diajukan',
            'catatan' => 'Pengajuan baru dikirim oleh siswa.',
        ]);

        return redirect()
            ->route('siswa.prestasi.show', $pengajuan)
            ->with('status', "Pengajuan berhasil dikirim dengan kode tiket {$pengajuan->kode_tiket}.");
    }

    public function show(PengajuanPrestasi $prestasi): View
    {
        $this->authorize('view', $prestasi);

        $prestasi->load(['ajang', 'logKurasi.kurator', 'sinkronSimt']);

        return view('siswa.prestasi.show', compact('prestasi'));
    }

    public function edit(PengajuanPrestasi $prestasi): View
    {
        $this->authorize('update', $prestasi);

        $ajangList = MasterAjang::where('is_verified', true)->orWhere('id', $prestasi->ajang_id)->orderBy('nama_ajang')->get();

        return view('siswa.prestasi.edit', array_merge(
            ['prestasi' => $prestasi, 'ajangList' => $ajangList],
            $this->formOptions()
        ));
    }

    public function update(Request $request, PengajuanPrestasi $prestasi): RedirectResponse
    {
        $this->authorize('update', $prestasi);

        $rules = array_merge([
            'ajang_id' => ['required', 'exists:master_ajang,id'],
            'file_sertifikat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'file_sk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'foto_kegiatan' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], $this->prestasiDetailRules());

        $validated = $request->validate($rules, $this->validationMessages());

        $ajang = MasterAjang::findOrFail($validated['ajang_id']);
        $capaianFinal = $this->resolveCapaian($validated);
        [$ketuaTim, $anggotaTim] = $this->normalizeTeamData($validated);

        $data = [
            'ajang_id' => $ajang->id,
            'cabang_lomba' => $validated['cabang_lomba'],
            'rumpun_talenta' => $validated['rumpun_talenta'],
            'kategori_kurasi' => $validated['kategori_kurasi'],
            'jenis_ajang' => $validated['jenis_ajang'],
            'tingkat_prestasi' => $validated['tingkat_prestasi'],
            'pembagian_lomba' => $validated['pembagian_lomba'],
            'capaian' => $capaianFinal,
            'kepesertaan' => $validated['kepesertaan'],
            'ketua_tim' => $ketuaTim,
            'anggota_tim' => $anggotaTim,
            'tanggal_sertifikat' => $validated['tanggal_sertifikat'],
            'poin' => PoinCalculator::hitung($validated['tingkat_prestasi'], $capaianFinal),
            'status_kurasi' => PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
            'catatan_revisi' => null,
        ];

        if ($request->hasFile('file_sertifikat')) {
            if ($prestasi->file_sertifikat) {
                Storage::disk('public')->delete($prestasi->file_sertifikat);
            }
            $data['file_sertifikat'] = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        if ($request->hasFile('file_sk')) {
            if ($prestasi->file_sk) {
                Storage::disk('public')->delete($prestasi->file_sk);
            }
            $data['file_sk'] = $request->file('file_sk')->store('sk', 'public');
        }

        if ($request->hasFile('foto_kegiatan')) {
            if ($prestasi->foto_kegiatan) {
                Storage::disk('public')->delete($prestasi->foto_kegiatan);
            }
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('foto_kegiatan', 'public');
        }

        $prestasi->update($data);

        LogKurasi::create([
            'pengajuan_id' => $prestasi->id,
            'kurator_id' => $request->user()->id,
            'status_aksi' => 'diajukan_ulang',
            'catatan' => 'Berkas diperbaiki dan diajukan ulang oleh siswa.',
        ]);

        return redirect()
            ->route('siswa.prestasi.show', $prestasi)
            ->with('status', 'Perbaikan pengajuan berhasil dikirim ulang untuk diverifikasi pembina.');
    }

    public function cetakCv(Request $request): Response
    {
        $user = $request->user();
        $prestasi = $user->prestasiTerkurasi()
            ->with(['ajang', 'sinkronSimt'])
            ->orderByDesc('tanggal_sertifikat')
            ->get();

        $totalPoin = $prestasi->sum('poin');
        $qrTarget = $prestasi->first()
            ? route('public.verifikasi', $prestasi->first()->kode_tiket)
            : route('public.index', ['q' => $user->nomor_induk]);

        $qrSvg = base64_encode(
            QrCode::format('svg')->size(110)->margin(0)->generate($qrTarget)
        );

        $pdf = Pdf::loadView('siswa.prestasi.cv_pdf', compact('user', 'prestasi', 'totalPoin', 'qrSvg', 'qrTarget'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('CV-Prestasi-'.$user->nomor_induk.'.pdf');
    }

    private function formOptions(): array
    {
        return [
            'capaianList' => PoinCalculator::CAPAIAN_LIST,
            'capaianKhususList' => PoinCalculator::CAPAIAN_KHUSUS_LIST,
            'capaianKhususGroup' => PoinCalculator::CAPAIAN_KHUSUS_GROUP,
            'tingkatList' => PoinCalculator::TINGKAT_LIST,
            'bidangList' => PoinCalculator::BIDANG_LIST,
            'kategoriKurasiList' => PoinCalculator::KATEGORI_KURASI_LIST,
            'jenisAjangList' => PoinCalculator::JENIS_AJANG_LIST,
            'pembagianLombaList' => PoinCalculator::PEMBAGIAN_LOMBA_LIST,
        ];
    }

    private function prestasiDetailRules(): array
    {
        return [
            'cabang_lomba' => ['required', 'string', 'max:255'],
            'rumpun_talenta' => ['required', Rule::in(PoinCalculator::BIDANG_LIST)],
            'kategori_kurasi' => ['required', Rule::in(PoinCalculator::KATEGORI_KURASI_LIST)],
            'jenis_ajang' => ['required', Rule::in(PoinCalculator::JENIS_AJANG_LIST)],
            'tingkat_prestasi' => ['required', Rule::in(PoinCalculator::TINGKAT_LIST)],
            'pembagian_lomba' => ['required', Rule::in(PoinCalculator::PEMBAGIAN_LOMBA_LIST)],
            'capaian' => ['required', Rule::in(array_merge(PoinCalculator::CAPAIAN_LIST, PoinCalculator::CAPAIAN_KHUSUS_LIST))],
            'capaian_khusus' => ['required_if:capaian,'.PoinCalculator::CAPAIAN_KHUSUS_GROUP, 'nullable', Rule::in(PoinCalculator::CAPAIAN_KHUSUS_LIST)],
            'kepesertaan' => ['required', Rule::in(['Individu', 'Beregu/Tim'])],
            'ketua_tim' => ['required_if:kepesertaan,Beregu/Tim', 'nullable', 'string', 'max:255'],
            'anggota_tim' => ['nullable', 'array'],
            'anggota_tim.*' => ['nullable', 'string', 'max:255'],
            'tanggal_sertifikat' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'file_sertifikat.max' => 'Ukuran file sertifikat maksimal 2MB.',
            'file_sk.max' => 'Ukuran file SK maksimal 2MB.',
            'foto_kegiatan.max' => 'Ukuran foto kegiatan maksimal 2MB.',
            'file_sertifikat.mimes' => 'Format sertifikat harus PDF, JPG, JPEG, atau PNG.',
            'ketua_tim.required_if' => 'Nama ketua tim wajib diisi untuk kepesertaan Beregu/Tim.',
            'capaian_khusus.required_if' => 'Pilih salah satu kategori Juara Harapan / Penghargaan Khusus / Honorable Mention.',
        ];
    }

    private function resolveCapaian(array $validated): string
    {
        if ($validated['capaian'] === PoinCalculator::CAPAIAN_KHUSUS_GROUP) {
            return (string) $validated['capaian_khusus'];
        }

        return (string) $validated['capaian'];
    }

    /**
     * @return array{0: ?string, 1: ?array<int, string>}
     */
    private function normalizeTeamData(array $validated): array
    {
        if ($validated['kepesertaan'] !== 'Beregu/Tim') {
            return [null, null];
        }

        $ketua = trim((string) ($validated['ketua_tim'] ?? ''));
        $anggota = array_values(array_filter(array_map(
            static fn ($nama) => trim((string) $nama),
            $validated['anggota_tim'] ?? []
        ), static fn (string $nama) => $nama !== ''));

        return [$ketua !== '' ? $ketua : null, $anggota];
    }
}
