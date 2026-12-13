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

        $siswaStats = [
            'total' => $user->pengajuanPrestasi()->count(),
            'terkurasi' => $user->pengajuanPrestasi()->where('status_kurasi', PengajuanPrestasi::STATUS_TERKURASI)->count(),
            'proses' => $user->pengajuanPrestasi()->whereIn('status_kurasi', [
                PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
                PengajuanPrestasi::STATUS_MENUNGGU_KURATOR,
            ])->count(),
            'revisi' => $user->pengajuanPrestasi()->where('status_kurasi', PengajuanPrestasi::STATUS_PERLU_REVISI)->count(),
            'poin' => (int) $user->prestasiTerkurasi()->sum('poin'),
        ];

        $riwayatTerbaru = $user->pengajuanPrestasi()
            ->with('ajang')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('user', 'stats', 'siswaStats', 'riwayatTerbaru'));
    }
}
