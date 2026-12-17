<?php

namespace App\Http\Controllers;

use App\Models\LogKurasi;
use App\Models\PengajuanPrestasi;
use App\Models\SinkronSimt;
use App\Models\User;
use App\Notifications\StatusPrestasiNotification;
use App\Services\PoinCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->input('status', '');

        $query = PengajuanPrestasi::with(['user', 'ajang', 'sinkronSimt']);

        if ($statusFilter !== '') {
            $query->where('status_kurasi', $statusFilter);
        } elseif ($user->hasRole('pembina') && ! $user->hasAnyRole(['kurator', 'admin'])) {
            $query->where('status_kurasi', PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA);
        } elseif ($user->hasRole('kurator') && ! $user->hasRole('admin')) {
            $query->whereIn('status_kurasi', [
                PengajuanPrestasi::STATUS_MENUNGGU_KURATOR,
                PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA,
            ]);
        }

        $antrean = $query->latest()->paginate(15)->withQueryString();

        return view('verifikasi.index', compact('antrean', 'statusFilter'));
    }

    public function show(PengajuanPrestasi $prestasi): View
    {
        $this->authorize('view', $prestasi);

        $prestasi->load(['user', 'ajang', 'anggotaUsers', 'logKurasi.kurator', 'sinkronSimt']);
        $tingkat = $prestasi->tingkat_prestasi ?: $prestasi->ajang->tingkat;
        $poinRekomendasi = PoinCalculator::hitung($tingkat, $prestasi->capaian);
        $matrix = PoinCalculator::matrix();

        return view('verifikasi.show', compact('prestasi', 'poinRekomendasi', 'matrix'));
    }

    public function proses(Request $request, PengajuanPrestasi $prestasi): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'aksi' => ['required', 'in:teruskan_kurator,terkurasi,perlu_revisi'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'poin' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        if ($validated['aksi'] === 'perlu_revisi' && empty(trim((string) ($validated['catatan'] ?? '')))) {
            return back()->withErrors(['catatan' => 'Catatan revisi wajib diisi saat mengembalikan berkas.']);
        }

        $prestasi->loadMissing(['user', 'anggotaUsers']);

        if ($validated['aksi'] === 'teruskan_kurator') {
            abort_unless($user->hasAnyRole(['pembina', 'admin']), 403);
            $prestasi->update([
                'status_kurasi' => PengajuanPrestasi::STATUS_MENUNGGU_KURATOR,
                'catatan_revisi' => null,
            ]);

            $kurators = User::role('kurator')->get();
            if ($kurators->isNotEmpty()) {
                Notification::send($kurators, new StatusPrestasiNotification(
                    $prestasi,
                    'Berkas Menunggu Kurator',
                    "Tiket {$prestasi->kode_tiket} ({$prestasi->cabang_lomba}) telah diteruskan oleh pembina.",
                    'teruskan_kurator',
                    route('verifikasi.show', $prestasi)
                ));
            }
        } elseif ($validated['aksi'] === 'terkurasi') {
            abort_unless($user->hasAnyRole(['kurator', 'admin']), 403);
            $tingkat = $prestasi->tingkat_prestasi ?: $prestasi->ajang->tingkat;
            $poinFinal = isset($validated['poin']) && $validated['poin'] !== null
                ? (int) $validated['poin']
                : PoinCalculator::hitung($tingkat, $prestasi->capaian);

            $prestasi->update([
                'status_kurasi' => PengajuanPrestasi::STATUS_TERKURASI,
                'poin' => $poinFinal,
                'catatan_revisi' => null,
            ]);

            SinkronSimt::firstOrCreate(
                ['pengajuan_id' => $prestasi->id],
                ['status_nasional' => 'belum_sinkron']
            );

            $recipients = collect([$prestasi->user])->merge($prestasi->anggotaUsers)->filter()->unique('id');
            Notification::send($recipients, new StatusPrestasiNotification(
                $prestasi,
                'Prestasi Lolos Kurasi',
                "Selamat! Prestasi {$prestasi->cabang_lomba} ({$prestasi->kode_tiket}) telah disetujui & terkurasi.",
                'terkurasi',
                route('siswa.prestasi.show', $prestasi)
            ));
        } else {
            abort_unless($user->hasAnyRole(['pembina', 'kurator', 'admin']), 403);
            $prestasi->update([
                'status_kurasi' => PengajuanPrestasi::STATUS_PERLU_REVISI,
                'catatan_revisi' => $validated['catatan'],
            ]);

            $recipients = collect([$prestasi->user])->merge($prestasi->anggotaUsers)->filter()->unique('id');
            Notification::send($recipients, new StatusPrestasiNotification(
                $prestasi,
                'Pengajuan Perlu Revisi',
                "Berkas {$prestasi->kode_tiket} dikembalikan untuk revisi: {$validated['catatan']}",
                'perlu_revisi',
                route('siswa.prestasi.edit', $prestasi)
            ));
        }

        LogKurasi::create([
            'pengajuan_id' => $prestasi->id,
            'kurator_id' => $user->id,
            'status_aksi' => $validated['aksi'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('verifikasi.show', $prestasi)
            ->with('status', 'Keputusan verifikasi berhasil disimpan.');
    }
}
