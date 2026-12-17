<?php

namespace App\Http\Controllers;

use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Models\User;
use App\Services\PoinCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $bidang = trim((string) $request->input('bidang', ''));
        $tingkat = trim((string) $request->input('tingkat', ''));

        $query = PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt'])
            ->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('cabang_lomba', 'like', "%{$q}%")
                    ->orWhere('kode_tiket', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nomor_induk', 'like', "%{$q}%");
                    })
                    ->orWhereHas('ajang', function ($a) use ($q) {
                        $a->where('nama_ajang', 'like', "%{$q}%");
                    });
            });
        }

        if ($bidang !== '') {
            $query->whereHas('ajang', fn ($a) => $a->where('bidang', $bidang));
        }

        if ($tingkat !== '') {
            $query->whereHas('ajang', fn ($a) => $a->where('tingkat', $tingkat));
        }

        $prestasi = $query->latest('tanggal_sertifikat')->paginate(12)->withQueryString();

        $totalPrestasi = PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)->count();
        $totalSiswaBerprestasi = PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)
            ->distinct('user_id')
            ->count('user_id');
        $totalSimt = DB::table('sinkron_simt')->where('status_nasional', 'terdaftar')->count();
        $totalJuaraSatu = PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)
            ->whereIn('capaian', ['Juara 1', 'Medali Emas'])
            ->count();

        return view('public.index', compact(
            'prestasi',
            'q',
            'bidang',
            'tingkat',
            'totalPrestasi',
            'totalSiswaBerprestasi',
            'totalSimt',
            'totalJuaraSatu'
        ));
    }

    public function tentang(): View
    {
        $tingkatRows = [
            'Nasional / Internasional' => [
                'juara_1' => PoinCalculator::hitung('Nasional', 'Juara 1'),
                'juara_2' => PoinCalculator::hitung('Nasional', 'Juara 2'),
                'juara_3' => PoinCalculator::hitung('Nasional', 'Juara 3'),
                'harapan' => PoinCalculator::hitung('Nasional', 'Finalis'),
            ],
            'Provinsi (Jawa Barat)' => [
                'juara_1' => PoinCalculator::hitung('Provinsi', 'Juara 1'),
                'juara_2' => PoinCalculator::hitung('Provinsi', 'Juara 2'),
                'juara_3' => PoinCalculator::hitung('Provinsi', 'Juara 3'),
                'harapan' => PoinCalculator::hitung('Provinsi', 'Finalis'),
            ],
            'Kabupaten Ciamis' => [
                'juara_1' => PoinCalculator::hitung('Kabupaten', 'Juara 1'),
                'juara_2' => PoinCalculator::hitung('Kabupaten', 'Juara 2'),
                'juara_3' => PoinCalculator::hitung('Kabupaten', 'Juara 3'),
                'harapan' => PoinCalculator::hitung('Kabupaten', 'Finalis'),
            ],
            'Kecamatan Lakbok' => [
                'juara_1' => PoinCalculator::hitung('Kecamatan', 'Juara 1'),
                'juara_2' => PoinCalculator::hitung('Kecamatan', 'Juara 2'),
                'juara_3' => PoinCalculator::hitung('Kecamatan', 'Juara 3'),
                'harapan' => PoinCalculator::hitung('Kecamatan', 'Finalis'),
            ],
            'Satuan Pendidikan (Internal)' => [
                'juara_1' => PoinCalculator::hitung('Sekolah', 'Juara 1'),
                'juara_2' => PoinCalculator::hitung('Sekolah', 'Juara 2'),
                'juara_3' => PoinCalculator::hitung('Sekolah', 'Juara 3'),
                'harapan' => PoinCalculator::hitung('Sekolah', 'Finalis'),
            ],
        ];

        return view('public.tentang', compact('tingkatRows'));
    }

    public function kurasiAjang(Request $request): View
    {
        $tiketQuery = strtoupper(trim((string) $request->input('tiket', '')));
        $hasilTiket = null;

        if ($tiketQuery !== '') {
            $hasilTiket = PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt', 'logKurasi.kurator'])
                ->where('kode_tiket', $tiketQuery)
                ->first();
        }

        $ajangResmi = MasterAjang::where('is_verified', true)
            ->orderBy('bidang')
            ->orderBy('nama_ajang')
            ->get();

        $contohTiket = PengajuanPrestasi::select('kode_tiket', 'status_kurasi')
            ->latest()
            ->take(3)
            ->get();

        return view('public.kurasi', compact('tiketQuery', 'hasilTiket', 'ajangResmi', 'contohTiket'));
    }

    public function verifikasi(string $kodeTiket): View
    {
        $prestasi = PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt', 'logKurasi.kurator'])
            ->where('kode_tiket', $kodeTiket)
            ->firstOrFail();

        return view('public.verifikasi', compact('prestasi'));
    }

    public function klasemen(Request $request): View
    {
        $filterBidang = trim((string) $request->input('bidang', ''));

        $rumpunMap = [
            'Sains, Riset, dan Inovasi' => ['Sains, Riset, dan Inovasi', 'Sains'],
            'Olahraga dan Ketangkasan' => ['Olahraga dan Ketangkasan', 'Olahraga'],
            'Seni Budaya' => ['Seni Budaya', 'Seni'],
            'Bahasa dan Sastra' => ['Bahasa dan Sastra'],
            'Keagamaan' => ['Keagamaan'],
        ];

        $allCurated = PengajuanPrestasi::with(['user', 'ajang'])
            ->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)
            ->get();

        $totalCurated = $allCurated->count();

        $filteredCurated = $filterBidang !== ''
            ? $allCurated->filter(function ($p) use ($filterBidang, $rumpunMap) {
                $bidang = $p->rumpun_talenta ?: ($p->ajang->bidang ?? '');
                $allowedKeys = $rumpunMap[$filterBidang] ?? [$filterBidang];

                return in_array($bidang, $allowedKeys, true);
            })
            : $allCurated;

        $leaderboard = $filteredCurated
            ->filter(fn ($p) => $p->user !== null)
            ->groupBy('user_id')
            ->map(function ($items) {
                $user = $items->first()->user;
                $emas = $items->whereIn('capaian', ['Juara 1', 'Medali Emas'])->count();
                $perak = $items->whereIn('capaian', ['Juara 2', 'Medali Perak'])->count();
                $perunggu = $items->whereIn('capaian', ['Juara 3', 'Medali Perunggu'])->count();
                $jumlah = $items->count();
                $penghargaan = max(0, $jumlah - ($emas + $perak + $perunggu));
                $terkurasiPuspresnas = $items->whereIn('kategori_kurasi', [
                    PengajuanPrestasi::KURASI_PUSPRESNAS,
                    PengajuanPrestasi::KURASI_KEMENDIKDASMEN,
                ])->count();

                return (object) [
                    'user' => $user,
                    'emas' => $emas,
                    'perak' => $perak,
                    'perunggu' => $perunggu,
                    'penghargaan' => $penghargaan,
                    'jumlah_prestasi' => $jumlah,
                    'terkurasi_puspresnas' => $terkurasiPuspresnas,
                ];
            })
            ->sort(function ($a, $b) {
                return [$b->emas, $b->perak, $b->perunggu, $b->penghargaan, $b->jumlah_prestasi, $a->user->nama_lengkap]
                    <=> [$a->emas, $a->perak, $a->perunggu, $a->penghargaan, $a->jumlah_prestasi, $b->user->nama_lengkap];
            })
            ->take(25)
            ->values();

        $rekapBidang = $allCurated
            ->groupBy(fn ($p) => $p->rumpun_talenta ?: ($p->ajang->bidang ?? 'Lainnya'))
            ->map(fn ($items) => $items->count());

        $rekapTahun = $allCurated
            ->groupBy(fn ($p) => $p->tanggal_sertifikat?->format('Y') ?? 'Tidak Diketahui')
            ->map(fn ($items) => $items->count())
            ->sortKeysDesc()
            ->all();

        return view('public.klasemen', compact(
            'leaderboard',
            'filterBidang',
            'totalCurated',
            'rekapBidang',
            'rekapTahun'
        ));
    }
}
