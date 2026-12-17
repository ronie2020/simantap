<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-slate-900">Detail Tiket {{ $prestasi->kode_tiket }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $prestasi->ajang->nama_ajang }} — {{ $prestasi->cabang_lomba }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full border {{ $prestasi->status_badge_class }}">
                    {{ $prestasi->status_label }}
                </span>
                @can('delete', $prestasi)
                    <form method="POST" action="{{ route('siswa.prestasi.destroy', $prestasi) }}" onsubmit="return confirm('Yakin ingin menghapus pengajuan {{ $prestasi->kode_tiket }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-semibold">
                            Hapus
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($prestasi->status_kurasi === 'perlu_revisi' && $prestasi->catatan_revisi)
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <p class="font-bold">Catatan Revisi dari Pemeriksa:</p>
                    <p class="mt-1">{{ $prestasi->catatan_revisi }}</p>
                    @can('update', $prestasi)
                        <a href="{{ route('siswa.prestasi.edit', $prestasi) }}" class="inline-block mt-3 px-4 py-1.5 rounded-lg bg-rose-700 text-white text-xs font-semibold hover:bg-rose-800">
                            Perbaiki Berkas Sekarang
                        </a>
                    @endcan
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="font-bold text-slate-900 mb-4">Alur Pelacakan Tiket</h3>
                @php
                    $steps = [
                        ['key' => 'menunggu_pembina', 'label' => 'Menunggu Pembina'],
                        ['key' => 'menunggu_kurator', 'label' => 'Menunggu Kurator'],
                        ['key' => 'terkurasi', 'label' => 'Terkurasi'],
                    ];
                    $activeIndex = match ($prestasi->status_kurasi) {
                        'menunggu_pembina' => 0,
                        'menunggu_kurator' => 1,
                        'terkurasi' => 2,
                        default => -1,
                    };
                @endphp
                <div class="grid grid-cols-3 gap-3 text-center text-xs font-semibold">
                    @foreach ($steps as $i => $s)
                        <div class="p-3 rounded-xl border {{ $activeIndex >= $i ? 'bg-indigo-50 border-indigo-300 text-indigo-800' : 'bg-slate-50 border-slate-200 text-slate-400' }}">
                            {{ $i + 1 }}. {{ $s['label'] }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs text-slate-500">Pembagian Lomba</dt>
                        <dd class="text-slate-800">{{ $prestasi->pembagian_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Capaian / Kepesertaan</dt>
                        <dd class="font-semibold text-slate-900">{{ $prestasi->capaian }} ({{ $prestasi->kepesertaan }})</dd>
                    </div>
                    @if ($prestasi->kepesertaan === 'Beregu/Tim' && ($prestasi->ketua_tim || ! empty($prestasi->anggota_tim)))
                        <div>
                            <dt class="text-xs text-slate-500">Tim (Ketua &amp; Anggota)</dt>
                            <dd class="text-slate-800">
                                <p class="font-semibold">Ketua: {{ $prestasi->ketua_tim ?? '-' }}</p>
                                @if (! empty($prestasi->anggota_tim))
                                    <ul class="list-disc list-inside text-xs text-slate-600 mt-1">
                                        @foreach ($prestasi->anggota_tim as $anggota)
                                            <li>{{ $anggota }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs text-slate-500">Rumpun Talenta / Tingkatan Prestasi</dt>
                        <dd class="text-slate-800">{{ $prestasi->rumpun_label }} • {{ $prestasi->tingkat_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Status Kurasi &amp; Jenis Ajang</dt>
                        <dd class="text-slate-800">
                            <span class="font-semibold text-indigo-700">{{ $prestasi->kategori_kurasi_label }}</span>
                            • {{ $prestasi->jenis_ajang ?? 'Ajang Kompetisi' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Tanggal Sertifikat</dt>
                        <dd class="text-slate-800">{{ $prestasi->tanggal_sertifikat->format('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Status Pelaporan SIMT</dt>
                        <dd class="font-semibold text-slate-900">
                            {{ $prestasi->sinkronSimt?->status_label ?? 'Belum Sinkron' }}
                            @if ($prestasi->sinkronSimt?->nomor_registrasi_kr)
                                <span class="text-emerald-700 font-mono text-xs ml-1">({{ $prestasi->sinkronSimt->nomor_registrasi_kr }})</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="space-y-3">
                    <p class="text-xs font-bold text-slate-500 uppercase">Dokumen Terunggah</p>
                    @if ($prestasi->hasBerkas('sertifikat'))
                        <a href="{{ route('berkas.show', [$prestasi, 'sertifikat']) }}" target="_blank" class="block p-3 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-800 font-semibold hover:bg-indigo-100">
                            Lihat Sertifikat / Piagam →
                        </a>
                    @else
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                            Berkas sertifikat tidak tersedia di penyimpanan.
                        </div>
                    @endif
                    @if ($prestasi->hasBerkas('sk'))
                        <a href="{{ route('berkas.show', [$prestasi, 'sk']) }}" target="_blank" class="block p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium hover:bg-slate-100">
                            Lihat SK / Surat Tugas →
                        </a>
                    @endif
                    @if ($prestasi->hasBerkas('foto'))
                        <a href="{{ route('berkas.show', [$prestasi, 'foto']) }}" target="_blank" class="block p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium hover:bg-slate-100">
                            Lihat Foto Kegiatan →
                        </a>
                    @endif
                    @if ($prestasi->status_kurasi === 'terkurasi')
                        <a href="{{ route('public.verifikasi', $prestasi->kode_tiket) }}" target="_blank" class="block p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold hover:bg-emerald-100">
                            Buka Halaman Verifikasi Publik →
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="font-bold text-slate-900 mb-3">Log Riwayat Kurasi</h3>
                <ul class="space-y-2 text-xs">
                    @foreach ($prestasi->logKurasi as $log)
                        <li class="flex justify-between items-start bg-slate-50 rounded-lg p-3">
                            <div>
                                <span class="font-bold text-slate-800 uppercase">{{ str_replace('_', ' ', $log->status_aksi) }}</span>
                                <span class="text-slate-500">oleh {{ $log->kurator->nama_lengkap }}</span>
                                @if ($log->catatan)
                                    <p class="text-slate-600 mt-0.5">{{ $log->catatan }}</p>
                                @endif
                            </div>
                            <span class="text-slate-400 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
