@extends('layouts.public')

@section('title', 'Kurasi & Ajang — SIMANTAP SMPN 3 Lakbok')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Kolom Kiri: Lacak Tiket + CTA Ajukan -->
            <div class="lg:col-span-7 space-y-8">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#0B3B8C] flex items-center justify-center text-lg">
                            <i class="fa-solid fa-magnifying-glass-location"></i>
                        </div>
                        <div>
                            <h1 class="font-display font-bold text-xl text-slate-900">Lacak Status Tiket Kurasi</h1>
                            <p class="text-xs text-slate-500">Masukkan kode tiket pengajuan prestasi untuk memantau progres validasi.</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('public.kurasi') }}" class="flex flex-col sm:flex-row gap-2.5 mb-3">
                        <input type="text" name="tiket" value="{{ $tiketQuery }}" placeholder="Contoh: SIM-2026-DEMO01"
                               class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold uppercase focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="px-5 py-3 rounded-xl bg-[#0B3B8C] hover:bg-blue-800 text-white font-bold text-sm transition">
                            Lacak Tiket
                        </button>
                    </form>

                    @if ($contohTiket->isNotEmpty())
                        <div class="flex flex-wrap gap-2 text-xs mb-5">
                            <span class="text-slate-500">Tiket sampel:</span>
                            @foreach ($contohTiket as $c)
                                <a href="{{ route('public.kurasi', ['tiket' => $c->kode_tiket]) }}" class="text-[#1565C0] font-semibold hover:underline">
                                    {{ $c->kode_tiket }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if ($tiketQuery !== '')
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/80">
                            @if ($hasilTiket)
                                @php
                                    $st = $hasilTiket->status_kurasi;
                                    $isSimt = $hasilTiket->sinkronSimt?->status_nasional === 'terdaftar';
                                    $stepPembina = in_array($st, ['menunggu_kurator', 'terkurasi'], true);
                                    $stepKurator = $st === 'terkurasi';
                                @endphp
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-200">
                                    <div>
                                        <span class="text-xs font-mono font-bold text-blue-700">{{ $hasilTiket->kode_tiket }}</span>
                                        <h2 class="font-bold text-slate-900 text-sm">
                                            {{ $hasilTiket->user->nama_lengkap }} — {{ $hasilTiket->cabang_lomba }} ({{ $hasilTiket->ajang->nama_ajang }})
                                        </h2>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $hasilTiket->status_badge_class }}">
                                        {{ $hasilTiket->status_label }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                                        <p class="font-bold"><i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i>1. Pengajuan</p>
                                        <p class="text-[11px] opacity-80 mt-0.5">Berkas diterima sistem</p>
                                    </div>
                                    <div class="p-3 rounded-xl {{ $stepPembina ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-300 text-amber-900' }}">
                                        <p class="font-bold">
                                            <i class="fa-solid {{ $stepPembina ? 'fa-circle-check text-emerald-600' : 'fa-clock text-amber-600' }} mr-1"></i>2. Pembina
                                        </p>
                                        <p class="text-[11px] opacity-80 mt-0.5">{{ $stepPembina ? 'Substansi sesuai' : 'Sedang diperiksa' }}</p>
                                    </div>
                                    <div class="p-3 rounded-xl {{ $stepKurator ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : ($st === 'menunggu_kurator' ? 'bg-amber-50 border-amber-300 text-amber-900' : 'bg-slate-100 border-slate-200 text-slate-500') }}">
                                        <p class="font-bold">
                                            <i class="fa-solid {{ $stepKurator ? 'fa-circle-check text-emerald-600' : ($st === 'menunggu_kurator' ? 'fa-clock text-amber-600' : 'fa-hourglass-half') }} mr-1"></i>3. Kurasi
                                        </p>
                                        <p class="text-[11px] opacity-80 mt-0.5">{{ $stepKurator ? "Lolos ({$hasilTiket->kategori_kurasi_label})" : 'Menunggu kurator' }}</p>
                                    </div>
                                    <div class="p-3 rounded-xl {{ $isSimt ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-100 border-slate-200 text-slate-500' }}">
                                        <p class="font-bold">
                                            <i class="fa-solid {{ $isSimt ? 'fa-circle-check text-emerald-600' : 'fa-hourglass-half' }} mr-1"></i>4. SIMT Nasional
                                        </p>
                                        <p class="text-[11px] opacity-80 mt-0.5">{{ $isSimt ? $hasilTiket->sinkronSimt->nomor_registrasi_kr : 'Antrean sinkron' }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4 text-sm text-rose-600 font-semibold">
                                    <i class="fa-solid fa-circle-exclamation mr-1.5"></i>Kode tiket <strong>{{ $tiketQuery }}</strong> tidak ditemukan.
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- CTA Ajukan Prestasi -->
                <div class="bg-gradient-to-r from-[#0B3B8C] to-[#1565C0] rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Punya Sertifikat Baru?</span>
                        <h2 class="font-display font-extrabold text-xl sm:text-2xl mt-1">Ajukan Klaim Prestasi Kamu</h2>
                        <p class="text-xs sm:text-sm text-blue-100 mt-1">Masuk menggunakan NISN untuk mengunggah sertifikat PDF/JPG dan mendapatkan kode tiket kurasi.</p>
                    </div>
                    <a href="{{ auth()->check() ? route('siswa.prestasi.create') : route('login') }}"
                       class="shrink-0 px-5 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-sm shadow transition text-center">
                        <i class="fa-solid fa-file-circle-plus mr-1.5"></i>{{ auth()->check() ? 'Ajukan Sekarang' : 'Masuk & Ajukan' }}
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Kalender Ajang Terkurasi -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm sticky top-24">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Daftar Resmi Sekolah</span>
                            <h2 class="font-display font-bold text-xl text-slate-900">Master Ajang Terkurasi</h2>
                        </div>
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-calendar-check"></i>
                        </span>
                    </div>

                    <div class="space-y-3">
                        @forelse ($ajangResmi as $a)
                            @php
                                $pill = match ($a->bidang) {
                                    'Sains', 'Sains, Riset, dan Inovasi' => 'bg-blue-100 text-blue-800',
                                    'Seni', 'Seni Budaya' => 'bg-rose-100 text-rose-800',
                                    'Olahraga', 'Olahraga dan Ketangkasan' => 'bg-emerald-100 text-emerald-800',
                                    'Bahasa dan Sastra' => 'bg-purple-100 text-purple-800',
                                    'Keagamaan' => 'bg-teal-100 text-teal-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <div class="p-4 rounded-2xl border border-slate-200 hover:border-blue-300 transition">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full font-bold {{ $pill }}">{{ $a->bidang }} • {{ $a->tingkat }}</span>
                                    <span class="text-emerald-600 font-bold"><i class="fa-solid fa-circle-check mr-1"></i>Resmi</span>
                                </div>
                                <h3 class="font-bold text-slate-900 text-sm">{{ $a->nama_ajang }}</h3>
                                <p class="text-xs text-slate-500 mt-1">{{ $a->penyelenggara }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">Belum ada master ajang terverifikasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
