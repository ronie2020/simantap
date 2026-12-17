<?php

namespace App\Http\Controllers;

use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Services\PoinCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicController extends Controller
{
    private const RUMPUN_ALIASES = [
        'Sains, Riset, dan Inovasi' => ['Sains, Riset, dan Inovasi', 'Sains'],
        'Olahraga dan Ketangkasan' => ['Olahraga dan Ketangkasan', 'Olahraga'],
        'Seni Budaya' => ['Seni Budaya', 'Seni'],
        'Bahasa dan Sastra' => ['Bahasa dan Sastra'],
        'Keagamaan' => ['Keagamaan'],
    ];

    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $bidang = trim((string) $request->input('bidang', ''));
        $tingkat = trim((string) $request->input('tingkat', ''));
        $pembagian = trim((string) $request->input('pembagian', ''));

        $query = PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt', 'anggotaUsers'])
            ->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('cabang_lomba', 'like', "%{$q}%")
                    ->orWhere('kode_tiket', 'like', "%{$q}%")
                    ->orWhere('ketua_tim', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nomor_induk', 'like', "%{$q}%");
                    })
                    ->orWhereHas('anggotaUsers', function ($u) use ($q) {
                        $u->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nomor_induk', 'like', "%{$q}%");
                    })
                    ->orWhereHas('ajang', function ($a) use ($q) {
                        $a->where('nama_ajang', 'like', "%{$q}%");
                    });
            });
        }

        if ($bidang !== '') {
            $keys = self::RUMPUN_ALIASES[$bidang] ?? [$bidang];
            $query->where(function ($sub) use ($keys) {
                $sub->whereIn('rumpun_talenta', $keys)
                    ->orWhere(function ($fallback) use ($keys) {
                        $fallback->whereNull('rumpun_talenta')
                            ->whereHas('ajang', fn ($a) => $a->whereIn('bidang', $keys));
                    });
            });
        }

        if ($tingkat !== '') {
            $query->where(function ($sub) use ($tingkat) {
                $sub->where('tingkat_prestasi', $tingkat)
                    ->orWhere(function ($fallback) use ($tingkat) {
                        $fallback->whereNull('tingkat_prestasi')
                            ->whereHas('ajang', fn ($a) => $a->where('tingkat', $tingkat));
                    });
            });
        }

        if ($pembagian !== '') {
            if ($pembagian === 'Murid / Peserta Didik / Siswa') {
                $query->where(function ($sub) use ($pembagian) {
                    $sub->where('pembagian_lomba', $pembagian)
                        ->orWhereNull('pembagian_lomba');
                });
            } else {
                $query->where('pembagian_lomba', $pembagian);
            }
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

        $pembagianList = PoinCalculator::PEMBAGIAN_LOMBA_LIST;
        $tingkatList = PoinCalculator::TINGKAT_LIST;

        return view('public.index', compact(
            'prestasi',
            'q',
            'bidang',
            'tingkat',
            'pembagian',
            'pembagianList',
            'tingkatList',
            'totalPrestasi',
            'totalSiswaBerprestasi',
            'totalSimt',
            'totalJuaraSatu'
        ));
    }

    public function tentang(): View
    {
        $rumpunList = PoinCalculator::BIDANG_LIST;
        $tingkatList = PoinCalculator::TINGKAT_LIST;
        $capaianList = PoinCalculator::CAPAIAN_LIST;
        $kategoriKurasiList = PoinCalculator::KATEGORI_KURASI_LIST;
        $pembagianLombaList = PoinCalculator::PEMBAGIAN_LOMBA_LIST;

        return view('public.tentang', compact(
            'rumpunList',
            'tingkatList',
            'capaianList',
            'kategoriKurasiList',
            'pembagianLombaList'
        ));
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
        $prestasi = PengajuanPrestasi::with(['user', 'ajang', 'anggotaUsers', 'sinkronSimt', 'logKurasi.kurator'])
            ->where('kode_tiket', $kodeTiket)
            ->firstOrFail();

        return view('public.verifikasi', compact('prestasi'));
    }

    public function klasemen(Request $request): View
    {
        $filterBidang = trim((string) $request->input('bidang', ''));
        $filterPembagian = trim((string) $request->input('pembagian', ''));

        $allCurated = PengajuanPrestasi::with(['user', 'ajang', 'anggotaUsers'])
            ->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)
            ->get();

        $totalCurated = $allCurated->count();

        $filteredCurated = $allCurated;
        if ($filterBidang !== '') {
            $allowedKeys = self::RUMPUN_ALIASES[$filterBidang] ?? [$filterBidang];
            $filteredCurated = $filteredCurated->filter(fn ($p) => in_array($p->rumpun_label, $allowedKeys, true));
        }
        if ($filterPembagian !== '') {
            $filteredCurated = $filteredCurated->filter(fn ($p) => $p->pembagian_label === $filterPembagian);
        }

        // Kumpulkan perolehan medali per peserta (pemilik pengajuan + anggota tim tertaut, tanpa duplikasi)
        $userStandings = [];
        foreach ($filteredCurated as $prestasi) {
            $participants = collect([$prestasi->user])
                ->merge($prestasi->anggotaUsers)
                ->filter()
                ->unique('id');

            foreach ($participants as $participant) {
                $uid = $participant->id;
                if (! isset($userStandings[$uid])) {
                    $userStandings[$uid] = [
                        'user' => $participant,
                        'emas' => 0,
                        'perak' => 0,
                        'perunggu' => 0,
                        'penghargaan' => 0,
                        'jumlah_prestasi' => 0,
                        'terkurasi_puspresnas' => 0,
                    ];
                }

                $userStandings[$uid]['jumlah_prestasi']++;
                if (in_array($prestasi->capaian, ['Juara 1', 'Medali Emas'], true)) {
                    $userStandings[$uid]['emas']++;
                } elseif (in_array($prestasi->capaian, ['Juara 2', 'Medali Perak'], true)) {
                    $userStandings[$uid]['perak']++;
                } elseif (in_array($prestasi->capaian, ['Juara 3', 'Medali Perunggu'], true)) {
                    $userStandings[$uid]['perunggu']++;
                } else {
                    $userStandings[$uid]['penghargaan']++;
                }

                if (in_array($prestasi->kategori_kurasi_label, [
                    PengajuanPrestasi::KURASI_PUSPRESNAS,
                    PengajuanPrestasi::KURASI_KEMENDIKDASMEN,
                ], true)) {
                    $userStandings[$uid]['terkurasi_puspresnas']++;
                }
            }
        }

        $leaderboard = collect($userStandings)
            ->map(fn ($row) => (object) $row)
            ->sort(function ($a, $b) {
                return [$b->emas, $b->perak, $b->perunggu, $b->penghargaan, $b->jumlah_prestasi, $a->user->nama_lengkap]
                    <=> [$a->emas, $a->perak, $a->perunggu, $a->penghargaan, $a->jumlah_prestasi, $b->user->nama_lengkap];
            })
            ->take(25)
            ->values();

        $rekapBidang = $allCurated
            ->groupBy(fn ($p) => $p->rumpun_label)
            ->map(fn ($items) => $items->count());

        $rekapTahun = $allCurated
            ->groupBy(fn ($p) => $p->tanggal_sertifikat?->format('Y') ?? 'Tidak Diketahui')
            ->map(fn ($items) => $items->count())
            ->sortKeysDesc()
            ->all();

        $pembagianList = PoinCalculator::PEMBAGIAN_LOMBA_LIST;

        return view('public.klasemen', compact(
            'leaderboard',
            'filterBidang',
            'filterPembagian',
            'pembagianList',
            'totalCurated',
            'rekapBidang',
            'rekapTahun'
        ));
    }
}
