<?php

namespace App\Http\Controllers;

use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Models\SinkronSimt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'menunggu_pembina' => PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA)->count(),
            'menunggu_kurator' => PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_MENUNGGU_KURATOR)->count(),
            'terkurasi' => PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)->count(),
            'perlu_revisi' => PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_PERLU_REVISI)->count(),
            'ajang_pending' => MasterAjang::where('is_verified', false)->count(),
            'simt_belum' => PengajuanPrestasi::where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)
                ->whereDoesntHave('sinkronSimt', fn ($q) => $q->where('status_nasional', 'terdaftar'))
                ->count(),
            'simt_terdaftar' => SinkronSimt::where('status_nasional', 'terdaftar')->count(),
        ];

        $userPrestasi = PengajuanPrestasi::forUser($user)->get();
        $userTerkurasi = $userPrestasi->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI);

        $siswaStats = [
            'total' => $userPrestasi->count(),
            'terkurasi' => $userTerkurasi->count(),
            'proses' => $userPrestasi->whereIn('status_kurasi', [
                PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
                PengajuanPrestasi::STATUS_MENUNGGU_KURATOR,
            ])->count(),
            'revisi' => $userPrestasi->where('status_kurasi', PengajuanPrestasi::STATUS_PERLU_REVISI)->count(),
            'emas' => $userTerkurasi->whereIn('capaian', ['Juara 1', 'Medali Emas'])->count(),
            'perak' => $userTerkurasi->whereIn('capaian', ['Juara 2', 'Medali Perak'])->count(),
            'perunggu' => $userTerkurasi->whereIn('capaian', ['Juara 3', 'Medali Perunggu'])->count(),
        ];

        $riwayatTerbaru = PengajuanPrestasi::forUser($user)
            ->with(['ajang', 'user', 'anggotaUsers'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('user', 'stats', 'siswaStats', 'riwayatTerbaru'));
    }
}
