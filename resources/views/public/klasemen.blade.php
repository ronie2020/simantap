@extends('layouts.public')

@section('title', 'Klasemen & Statistik — SIMANTAP SMPN 3 Lakbok')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-[#1565C0]">Pemetaan &amp; Perbandingan Talenta</span>
            <h1 class="font-display font-extrabold text-3xl text-slate-900">Klasemen Siswa &amp; Statistik Capaian</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Leaderboard Siswa (Konsep Klasemen Medali Puspresnas) -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-6">
                    <div>
                        <h2 class="font-display font-bold text-xl text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-ranking-star text-amber-500"></i>
                            Klasemen Perolehan Medali &amp; Prestasi Siswa
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Mengacu pada konsep klasemen SIMT Puspresnas berdasarkan perolehan Emas (Juara 1), Perak (Juara 2), Perunggu (Juara 3), dan Penghargaan lainnya.
                        </p>
                    </div>
                    <form method="GET" class="flex flex-wrap gap-2">
                        <select name="bidang" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-slate-50">
                            <option value="">Semua Rumpun Talenta</option>
                            <option value="Sains, Riset, dan Inovasi" @selected($filterBidang === 'Sains, Riset, dan Inovasi')>Sains, Riset, dan Inovasi</option>
                            <option value="Olahraga dan Ketangkasan" @selected($filterBidang === 'Olahraga dan Ketangkasan')>Olahraga dan Ketangkasan</option>
                            <option value="Seni Budaya" @selected($filterBidang === 'Seni Budaya')>Seni Budaya</option>
                            <option value="Bahasa dan Sastra" @selected($filterBidang === 'Bahasa dan Sastra')>Bahasa dan Sastra</option>
                            <option value="Keagamaan" @selected($filterBidang === 'Keagamaan')>Keagamaan</option>
                        </select>
                        <select name="pembagian" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-slate-50">
                            <option value="">Semua Pembagian Lomba</option>
                            @foreach ($pembagianList as $p)
                                <option value="{{ $p }}" @selected($filterPembagian === $p)>{{ $p }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="space-y-3">
                    @forelse ($leaderboard as $idx => $row)
                        @php
                            $rankBadge = match ($idx) {
                                0 => 'bg-amber-400 text-slate-900',
                                1 => 'bg-slate-300 text-slate-900',
                                2 => 'bg-amber-700 text-white',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl border border-slate-200/80 hover:border-blue-300 bg-slate-50/50 transition">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-xl {{ $rankBadge }} font-display font-extrabold text-sm flex items-center justify-center shrink-0">
                                    #{{ $idx + 1 }}
                                </span>
                                <div>
                                    <p class="font-bold text-slate-900 text-sm sm:text-base">{{ $row->user->nama_lengkap }}</p>
                                    <p class="text-xs text-slate-500">
                                        NISN: {{ $row->user->nomor_induk }} @if ($row->user->kelas) • Kelas {{ $row->user->kelas }} @endif • {{ $row->jumlah_prestasi }} Prestasi
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <div class="flex items-center gap-1.5 text-center">
                                    <div class="px-2 py-1 rounded-lg bg-amber-50 border border-amber-200 min-w-[44px]" title="Juara 1 / Medali Emas">
                                        <span class="block font-display font-extrabold text-sm text-amber-700">{{ $row->emas }}</span>
                                        <span class="block text-[9px] font-bold uppercase text-amber-600">Emas</span>
                                    </div>
                                    <div class="px-2 py-1 rounded-lg bg-slate-100 border border-slate-300 min-w-[44px]" title="Juara 2 / Medali Perak">
                                        <span class="block font-display font-extrabold text-sm text-slate-700">{{ $row->perak }}</span>
                                        <span class="block text-[9px] font-bold uppercase text-slate-500">Perak</span>
                                    </div>
                                    <div class="px-2 py-1 rounded-lg bg-orange-50 border border-orange-200 min-w-[48px]" title="Juara 3 / Medali Perunggu">
                                        <span class="block font-display font-extrabold text-sm text-orange-700">{{ $row->perunggu }}</span>
                                        <span class="block text-[9px] font-bold uppercase text-orange-600">Perunggu</span>
                                    </div>
                                    <div class="px-2 py-1 rounded-lg bg-blue-50 border border-blue-200 min-w-[46px]" title="Juara Harapan / Penghargaan Khusus / Finalis / Kualifikasi">
                                        <span class="block font-display font-extrabold text-sm text-[#0B3B8C]">{{ $row->penghargaan }}</span>
                                        <span class="block text-[9px] font-bold uppercase text-blue-600">Lainnya</span>
                                    </div>
                                </div>
                                <a href="{{ route('public.index', ['q' => $row->user->nomor_induk]) }}" title="Lihat Prestasi" class="w-9 h-9 rounded-xl bg-white border border-slate-200 hover:bg-blue-50 text-[#0B3B8C] flex items-center justify-center transition shrink-0">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-8">Belum ada data prestasi untuk kategori ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Grafik Perbandingan -->
            <div class="lg:col-span-5 space-y-6">
                @php $denom = max($totalCurated, 1); @endphp
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm">
                    <h2 class="font-display font-bold text-lg text-slate-900 mb-1">Perbandingan Rumpun Talenta</h2>
                    <p class="text-xs text-slate-500 mb-5">Distribusi prestasi terkurasi berdasarkan 5 rumpun talenta.</p>
                    <div class="space-y-4">
                        @php
                            $domains = [
                                ['label' => 'Sains, Riset, dan Inovasi', 'keys' => ['Sains, Riset, dan Inovasi', 'Sains'], 'color' => 'bg-blue-600'],
                                ['label' => 'Olahraga dan Ketangkasan', 'keys' => ['Olahraga dan Ketangkasan', 'Olahraga'], 'color' => 'bg-emerald-500'],
                                ['label' => 'Seni Budaya', 'keys' => ['Seni Budaya', 'Seni'], 'color' => 'bg-rose-500'],
                                ['label' => 'Bahasa dan Sastra', 'keys' => ['Bahasa dan Sastra'], 'color' => 'bg-purple-500'],
                                ['label' => 'Keagamaan', 'keys' => ['Keagamaan'], 'color' => 'bg-teal-500'],
                            ];
                        @endphp
                        @foreach ($domains as $d)
                            @php
                                $cnt = collect($d['keys'])->sum(fn ($k) => (int) ($rekapBidang[$k] ?? 0));
                                $pct = (int) round(($cnt / $denom) * 100);
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs font-bold mb-1.5">
                                    <span class="text-slate-700">{{ $d['label'] }}</span>
                                    <span class="text-slate-900">{{ $cnt }} Prestasi ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="{{ $d['color'] }} h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm">
                    <h2 class="font-display font-bold text-lg text-slate-900 mb-1">Sebaran Prestasi per Tahun</h2>
                    <p class="text-xs text-slate-500 mb-5">Perkembangan capaian prestasi terkurasi siswa SMPN 3 Lakbok setiap tahun.</p>
                    <div class="space-y-4">
                        @forelse ($rekapTahun as $tahun => $cnt)
                            @php $pct = (int) round(($cnt / $denom) * 100); @endphp
                            <div>
                                <div class="flex justify-between text-xs font-bold mb-1.5">
                                    <span class="text-slate-700">Tahun {{ $tahun }}</span>
                                    <span class="text-[#0B3B8C]">{{ $cnt }} Prestasi ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="bg-[#0B3B8C] h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 text-center py-4">Belum ada data prestasi terkurasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
