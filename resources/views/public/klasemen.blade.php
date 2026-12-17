@extends('layouts.public')

@section('title', 'Klasemen & Statistik — SIMANTAP SMPN 3 Lakbok')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-[#1565C0]">Pemetaan & Perbandingan Talenta</span>
            <h1 class="font-display font-extrabold text-3xl text-slate-900">Klasemen Siswa & Statistik Capaian</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Leaderboard Siswa -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <h2 class="font-display font-bold text-xl text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-ranking-star text-amber-500"></i>
                        Peringkat Poin Talenta Siswa
                    </h2>
                    <form method="GET">
                        <select name="bidang" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-slate-50">
                            <option value="">Semua Rumpun Talenta</option>
                            <option value="Sains, Riset, dan Inovasi" @selected($filterBidang === 'Sains, Riset, dan Inovasi')>Sains, Riset, dan Inovasi</option>
                            <option value="Olahraga dan Ketangkasan" @selected($filterBidang === 'Olahraga dan Ketangkasan')>Olahraga dan Ketangkasan</option>
                            <option value="Seni Budaya" @selected($filterBidang === 'Seni Budaya')>Seni Budaya</option>
                            <option value="Bahasa dan Sastra" @selected($filterBidang === 'Bahasa dan Sastra')>Bahasa dan Sastra</option>
                            <option value="Keagamaan" @selected($filterBidang === 'Keagamaan')>Keagamaan</option>
                        </select>
                    </form>
                </div>

                <div class="space-y-3">
                    @forelse ($leaderboard as $idx => $siswa)
                        @php
                            $rankBadge = match ($idx) {
                                0 => 'bg-amber-400 text-slate-900',
                                1 => 'bg-slate-300 text-slate-900',
                                2 => 'bg-amber-700 text-white',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-200/80 hover:border-blue-300 bg-slate-50/50 transition">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-xl {{ $rankBadge }} font-display font-extrabold text-sm flex items-center justify-center shrink-0">
                                    #{{ $idx + 1 }}
                                </span>
                                <div>
                                    <p class="font-bold text-slate-900 text-sm sm:text-base">{{ $siswa->nama_lengkap }}</p>
                                    <p class="text-xs text-slate-500">
                                        NISN: {{ $siswa->nomor_induk }} @if ($siswa->kelas) • Kelas {{ $siswa->kelas }} @endif • {{ $siswa->jumlah_prestasi }} Prestasi
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="text-right">
                                    <span class="font-display font-extrabold text-lg text-[#0B3B8C]">{{ $siswa->total_poin ?? 0 }}</span>
                                    <span class="block text-[10px] font-bold uppercase text-slate-400">Poin</span>
                                </div>
                                <a href="{{ route('public.index', ['q' => $siswa->nomor_induk]) }}" title="Lihat Prestasi" class="w-9 h-9 rounded-xl bg-white border border-slate-200 hover:bg-blue-50 text-[#0B3B8C] flex items-center justify-center transition">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-8">Belum ada data poin untuk kategori ini.</p>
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
                            $mapBidang = $rekapBidang->keyBy('bidang');
                        @endphp
                        @foreach ($domains as $d)
                            @php
                                $cnt = collect($d['keys'])->sum(fn ($k) => (int) ($mapBidang[$k]->total ?? 0));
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
                    <h2 class="font-display font-bold text-lg text-slate-900 mb-1">Sebaran Prestasi per Jenjang Kelas</h2>
                    <p class="text-xs text-slate-500 mb-5">Pemetaan regenerasi talenta siswa SMPN 3 Lakbok.</p>
                    <div class="space-y-4">
                        @foreach ($rekapJenjang as $jenjang => $cnt)
                            @php $pct = (int) round(($cnt / $denom) * 100); @endphp
                            <div>
                                <div class="flex justify-between text-xs font-bold mb-1.5">
                                    <span class="text-slate-700">Jenjang Kelas {{ $jenjang }}</span>
                                    <span class="text-[#0B3B8C]">{{ $cnt }} Prestasi ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="bg-[#0B3B8C] h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
