<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-slate-900">Pemeriksaan Berkas — {{ $prestasi->kode_tiket }}</h2>
                <p class="text-xs text-slate-500">{{ $prestasi->user->nama_lengkap }} ({{ $prestasi->user->nomor_induk }})</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1.5 rounded-full border {{ $prestasi->status_badge_class }}">
                {{ $prestasi->status_label }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="font-bold text-slate-900 mb-3">Pratinjau Sertifikat</h3>
                        @if ($prestasi->hasBerkas('sertifikat'))
                            @php
                                $ext = strtolower(pathinfo($prestasi->file_sertifikat, PATHINFO_EXTENSION));
                                $url = route('berkas.show', [$prestasi, 'sertifikat']);
                            @endphp
                            @if ($ext === 'pdf')
                                <iframe src="{{ $url }}" class="w-full h-[520px] rounded-xl border border-slate-200"></iframe>
                            @else
                                <img src="{{ $url }}" alt="Sertifikat" class="w-full rounded-xl border border-slate-200 max-h-[520px] object-contain bg-slate-50">
                            @endif
                        @else
                            <div class="rounded-xl border border-dashed border-amber-300 bg-amber-50 p-8 text-center text-sm text-amber-800">
                                <p class="font-semibold">Berkas sertifikat fisik tidak ditemukan di penyimpanan.</p>
                                <p class="text-xs text-amber-700 mt-1">Catatan: data demo bawaan tidak menyertakan file PDF fisik, atau berkas belum berhasil tersimpan.</p>
                            </div>
                        @endif

                        <div class="mt-3 flex flex-wrap gap-2 text-xs">
                            @if ($prestasi->hasBerkas('sertifikat'))
                                <a href="{{ route('berkas.show', [$prestasi, 'sertifikat']) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold">Buka Tab Baru</a>
                            @endif
                            @if ($prestasi->hasBerkas('sk'))
                                <a href="{{ route('berkas.show', [$prestasi, 'sk']) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100 font-semibold">Lihat SK / Surat Tugas</a>
                            @endif
                            @if ($prestasi->hasBerkas('foto'))
                                <a href="{{ route('berkas.show', [$prestasi, 'foto']) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 hover:bg-amber-100 font-semibold">Lihat Foto Kegiatan</a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 text-sm space-y-3">
                        <h3 class="font-bold text-slate-900 text-base">Data Klaim Prestasi</h3>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Pengaju</span><span class="col-span-2 font-semibold">{{ $prestasi->user->nama_lengkap }} ({{ $prestasi->user->kelas ?? '-' }})</span></div>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Pembagian</span><span class="col-span-2">{{ $prestasi->pembagian_label }}</span></div>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Ajang</span><span class="col-span-2 font-medium">{{ $prestasi->ajang->nama_ajang }} ({{ $prestasi->jenis_ajang ?? 'Ajang Kompetisi' }})</span></div>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Cabang</span><span class="col-span-2">{{ $prestasi->cabang_lomba }}</span></div>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Rumpun / Tingkat</span><span class="col-span-2">{{ $prestasi->rumpun_label }} • {{ $prestasi->tingkat_label }}</span></div>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Status Kurasi</span><span class="col-span-2 font-semibold text-sky-700">{{ $prestasi->kategori_kurasi_label }}</span></div>
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Capaian</span><span class="col-span-2 font-bold text-indigo-700">{{ $prestasi->capaian }} ({{ $prestasi->kepesertaan }})</span></div>
                        @if ($prestasi->kepesertaan === 'Beregu/Tim' && ($prestasi->ketua_tim || ! empty($prestasi->anggota_tim)))
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-500">Anggota Tim</span>
                                <div class="col-span-2 text-xs text-slate-700">
                                    <p class="font-semibold">Ketua: {{ $prestasi->ketua_tim ?? '-' }}</p>
                                    @if (! empty($prestasi->anggota_tim))
                                        <p class="mt-0.5">Anggota: {{ implode(', ', $prestasi->anggota_tim) }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="grid grid-cols-3 gap-2"><span class="text-slate-500">Tanggal</span><span class="col-span-2">{{ $prestasi->tanggal_sertifikat->format('d F Y') }}</span></div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                        <h3 class="font-bold text-slate-900 mb-3">Keputusan Verifikasi</h3>

                        @if ($prestasi->status_kurasi === \App\Models\PengajuanPrestasi::STATUS_TERKURASI)
                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                                <p class="font-bold">Berkas ini sudah Terkurasi resmi.</p>
                                <p class="text-xs mt-1">Prestasi sudah masuk ke portofolio publik &amp; antrean sinkronisasi SIMT.</p>
                            </div>
                            @hasanyrole('kurator|admin')
                                <details class="mt-3 text-xs">
                                    <summary class="cursor-pointer font-semibold text-rose-700 hover:underline">Batalkan / Kembalikan untuk Revisi</summary>
                                    <form method="POST" action="{{ route('verifikasi.proses', $prestasi) }}" class="mt-3 space-y-3">
                                        @csrf
                                        <textarea name="catatan" rows="2" required class="block w-full rounded-lg border-slate-300 text-sm" placeholder="Alasan pengembalian berkas...">{{ old('catatan') }}</textarea>
                                        <x-input-error :messages="$errors->get('catatan')" />
                                        <button type="submit" name="aksi" value="perlu_revisi" class="w-full py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                            Kembalikan (Perlu Revisi)
                                        </button>
                                    </form>
                                </details>
                            @endhasanyrole
                        @elseif ($prestasi->status_kurasi === \App\Models\PengajuanPrestasi::STATUS_PERLU_REVISI)
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                                <p class="font-bold">Menunggu perbaikan berkas oleh siswa.</p>
                                @if ($prestasi->catatan_revisi)
                                    <p class="text-xs mt-1">Catatan terakhir: {{ $prestasi->catatan_revisi }}</p>
                                @endif
                            </div>
                        @else
                            <form method="POST" action="{{ route('verifikasi.proses', $prestasi) }}" class="space-y-4">
                                @csrf

                                <div>
                                    <x-input-label for="catatan" value="Catatan Pemeriksaan / Alasan Revisi" />
                                    <textarea id="catatan" name="catatan" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Wajib diisi jika mengembalikan berkas untuk revisi...">{{ old('catatan') }}</textarea>
                                    <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                                </div>

                                <div class="flex flex-col gap-2">
                                    @if ($prestasi->status_kurasi === \App\Models\PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA)
                                        @hasanyrole('pembina|admin')
                                            <button type="submit" name="aksi" value="teruskan_kurator" class="w-full py-2.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">
                                                Teruskan ke Kurator
                                            </button>
                                        @endhasanyrole
                                    @endif

                                    @hasanyrole('kurator|admin')
                                        <button type="submit" name="aksi" value="terkurasi" class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                                            Setujui &amp; Terkurasi
                                        </button>
                                    @endhasanyrole

                                    <button type="submit" name="aksi" value="perlu_revisi" class="w-full py-2.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold">
                                        Kembalikan (Perlu Revisi)
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h4 class="font-bold text-slate-800 text-sm mb-2">Log Riwayat</h4>
                        <ul class="space-y-2 text-xs">
                            @foreach ($prestasi->logKurasi as $log)
                                <li class="p-2.5 bg-slate-50 rounded-lg">
                                    <span class="font-bold uppercase text-slate-700">{{ str_replace('_', ' ', $log->status_aksi) }}</span>
                                    — {{ $log->kurator->nama_lengkap }}
                                    <span class="text-slate-400">({{ $log->created_at->format('d/m/Y H:i') }})</span>
                                    @if ($log->catatan)
                                        <p class="text-slate-600 mt-0.5">{{ $log->catatan }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
