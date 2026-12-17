@extends('layouts.public')

@section('title', 'SIMANTAP — Sistem Informasi Manajemen Talenta & Prestasi | SMPN 3 Lakbok')

@section('content')
    <!-- Hero Section ala SIMT Puspresnas -->
    <section class="relative overflow-hidden hero-gradient text-white">
        <div class="absolute inset-0 map-pattern pointer-events-none"></div>

        <!-- Aksen Gelombang Pita Merah Putih -->
        <svg class="hidden md:block absolute top-0 right-0 h-full w-64 pointer-events-none opacity-95" viewBox="0 0 200 500" fill="none" preserveAspectRatio="none">
            <path d="M200 0 C130 90, 90 180, 175 260 C230 315, 140 410, 200 500 L200 0 Z" fill="#DC2626"/>
            <path d="M200 40 C155 115, 120 190, 190 265 C235 315, 165 405, 200 480 L200 40 Z" fill="#FFFFFF"/>
        </svg>
        <svg class="hidden md:block absolute bottom-0 left-0 w-44 h-36 pointer-events-none opacity-90" viewBox="0 0 200 160" fill="none">
            <path d="M0 40 C60 55, 95 105, 130 160 L0 160 Z" fill="#DC2626"/>
            <path d="M0 75 C45 85, 75 120, 100 160 L0 160 Z" fill="#FFFFFF"/>
        </svg>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Kolom Kiri: Ilustrasi Perahu Talenta -->
                <div class="lg:col-span-5 flex flex-col items-center lg:items-start text-center lg:text-left">
                    <div class="relative w-64 sm:w-72 mb-5 animate-float">
                        <svg viewBox="0 0 320 220" class="w-full h-auto drop-shadow-2xl">
                            <path d="M155 25 L155 135 L85 135 Z" fill="#FBBF24"/>
                            <path d="M162 35 L162 135 L225 135 Z" fill="#F59E0B"/>
                            <rect x="153" y="15" width="5" height="125" rx="2" fill="#E2E8F0"/>
                            <rect x="158" y="16" width="32" height="10" rx="1" fill="#DC2626"/>
                            <rect x="158" y="26" width="32" height="10" rx="1" fill="#FFFFFF"/>
                            <circle cx="115" cy="115" r="18" fill="#FDE68A"/>
                            <path d="M98 112 C98 96, 132 96, 132 112" fill="#1E293B"/>
                            <rect x="102" y="132" width="26" height="22" rx="6" fill="#FFFFFF"/>
                            <circle cx="160" cy="112" r="19" fill="#3B82F6"/>
                            <circle cx="160" cy="114" r="14" fill="#FDE68A"/>
                            <rect x="146" y="131" width="28" height="22" rx="6" fill="#FFFFFF"/>
                            <circle cx="205" cy="116" r="17" fill="#FDE68A"/>
                            <path d="M190 110 C192 96, 220 96, 220 110" fill="#0F172A"/>
                            <rect x="192" y="133" width="26" height="21" rx="6" fill="#FFFFFF"/>
                            <circle cx="205" cy="143" r="5" fill="#FBBF24"/>
                            <path d="M60 145 L260 145 C245 185, 200 198, 160 198 C120 198, 75 185, 60 145 Z" fill="#D97706"/>
                            <path d="M68 145 L252 145 C240 175, 198 186, 160 186 C122 186, 80 175, 68 145 Z" fill="#F59E0B"/>
                            <text x="160" y="171" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="13" letter-spacing="1.5">SMPN 3 LAKBOK</text>
                            <path d="M45 196 Q85 184 125 196 T205 196 T275 196" stroke="#60A5FA" stroke-width="5" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                    <p class="text-sm sm:text-base text-blue-100 leading-relaxed max-w-md">
                        <strong class="text-white">SIMANTAP</strong> sebagai pangkalan data talenta SMPN 3 Lakbok mendukung pencatatan, kurasi internal, dan pemetaan prestasi siswa yang terintegrasi dengan standar <strong class="text-amber-300">SIMT Puspresnas</strong>.
                    </p>
                </div>

                <!-- Kolom Kanan: Judul & Pencarian -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-amber-300 mb-3">
                        <i class="fa-solid fa-certificate"></i>
                        <span>Terintegrasi Kurasi Talenta Kemendikdasmen</span>
                    </div>
                    <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-white mb-2">
                        SIMANTAP
                    </h1>
                    <p class="text-lg sm:text-xl font-medium text-blue-100 mb-1">
                        Sistem Informasi Manajemen Talenta dan Prestasi
                    </p>
                    <div class="w-24 h-1.5 bg-amber-400 rounded-full mb-7"></div>

                    <form method="GET" action="{{ route('public.index') }}" class="bg-white/10 backdrop-blur-md border border-white/20 p-5 sm:p-6 rounded-2xl shadow-2xl">
                        <label for="hero-search-input" class="block text-base sm:text-lg font-bold text-white mb-3">
                            Cek Portofolio Prestasi Kamu
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <div class="relative flex-1">
                                <input
                                    type="text"
                                    id="hero-search-input"
                                    name="q"
                                    value="{{ $q }}"
                                    placeholder="Ketik NISN, Nama Peserta Didik, atau Cabang Lomba..."
                                    class="w-full pl-4 pr-10 py-3.5 rounded-xl bg-white text-slate-900 placeholder-slate-400 font-medium text-sm sm:text-base focus:outline-none focus:ring-4 focus:ring-amber-400/50 shadow-inner"
                                >
                            </div>
                            <button type="submit" class="px-6 py-3.5 rounded-xl bg-[#1565C0] hover:bg-blue-500 active:scale-95 text-white font-bold text-sm sm:text-base flex items-center justify-center gap-2 shadow-lg transition-all border border-blue-400/30">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Cari Data</span>
                            </button>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-blue-100">
                            <span class="opacity-80">Contoh cepat:</span>
                            <a href="{{ route('public.index', ['q' => '0091234567']) }}" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-white font-medium transition">0091234567</a>
                            <a href="{{ route('public.index', ['q' => 'Aulia Rahman']) }}" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-white font-medium transition">Aulia Rahman</a>
                            <a href="{{ route('public.index', ['q' => 'OSN']) }}" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-white font-medium transition">OSN</a>
                            <a href="{{ route('public.index', ['q' => 'FLS2N']) }}" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-white font-medium transition">FLS2N</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Statistik -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#0B3B8C] flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Prestasi Terkurasi</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">{{ $totalPrestasi }}</p>
                    <p class="text-xs text-emerald-600 font-medium mt-0.5"><i class="fa-solid fa-arrow-trend-up"></i> Terverifikasi Sekolah</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-users-rays"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Siswa Bertalenta</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">{{ $totalSiswaBerprestasi }}</p>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Tersebar di Kelas VII–IX</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Terverifikasi SIMT</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">{{ $totalSimt }}</p>
                    <p class="text-xs text-emerald-600 font-medium mt-0.5">Sinkron Puspresnas</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Juara 1 / Emas</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">{{ $totalJuaraSatu }}</p>
                    <p class="text-xs text-indigo-600 font-medium mt-0.5">Kabupaten s.d. Nasional</p>
                </div>
            </div>
        </div>

        <!-- Etalase Prestasi Terkurasi -->
        <div class="mt-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1565C0]">Etalase Capaian Siswa</span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Prestasi Terkurasi SMPN 3 Lakbok</h2>
                    @if ($q || $bidang || $tingkat || $pembagian)
                        <p class="text-xs text-slate-500 mt-1">
                            Menampilkan {{ $prestasi->total() }} hasil filter
                            @if ($q) untuk "<strong>{{ $q }}</strong>" @endif
                            — <a href="{{ route('public.index') }}" class="text-[#1565C0] font-bold hover:underline">Reset</a>
                        </p>
                    @endif
                </div>

                <!-- Filter Bidang Talenta & Pembagian Lomba -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <div class="flex flex-wrap gap-2">
                        @php
                            $bidangFilters = [
                                '' => 'Semua Rumpun',
                                'Sains, Riset, dan Inovasi' => 'Sains, Riset & Inovasi',
                                'Olahraga dan Ketangkasan' => 'Olahraga & Ketangkasan',
                                'Seni Budaya' => 'Seni Budaya',
                                'Bahasa dan Sastra' => 'Bahasa & Sastra',
                                'Keagamaan' => 'Keagamaan',
                            ];
                        @endphp
                        @foreach ($bidangFilters as $val => $label)
                            <a href="{{ route('public.index', array_filter(['q' => $q, 'bidang' => $val, 'tingkat' => $tingkat, 'pembagian' => $pembagian])) }}"
                               class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $bidang === $val ? 'bg-[#0B3B8C] text-white shadow' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('public.index') }}" class="flex items-center gap-2">
                        @if ($q)<input type="hidden" name="q" value="{{ $q }}">@endif
                        @if ($bidang)<input type="hidden" name="bidang" value="{{ $bidang }}">@endif
                        @if ($tingkat)<input type="hidden" name="tingkat" value="{{ $tingkat }}">@endif
                        <select name="pembagian" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white">
                            <option value="">Semua Pembagian Lomba</option>
                            @foreach ($pembagianList as $p)
                                <option value="{{ $p }}" @selected($pembagian === $p)>{{ $p }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            @if ($prestasi->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                    <i class="fa-solid fa-folder-open text-3xl text-slate-300 mb-2"></i>
                    <p class="text-slate-700 font-semibold">Data prestasi terkurasi tidak ditemukan.</p>
                    <p class="text-xs text-slate-400 mt-1">Coba kata kunci lain atau cek status tiket pada menu <strong>Kurasi & Ajang</strong>.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($prestasi as $item)
                        @php
                            $bidangLabel = $item->rumpun_label;
                            $tingkatLabel = $item->tingkat_label;
                            $badgeColor = match ($bidangLabel) {
                                'Sains', 'Sains, Riset, dan Inovasi' => 'bg-blue-100 text-blue-800',
                                'Seni', 'Seni Budaya' => 'bg-rose-100 text-rose-800',
                                'Olahraga', 'Olahraga dan Ketangkasan' => 'bg-emerald-100 text-emerald-800',
                                'Bahasa dan Sastra' => 'bg-purple-100 text-purple-800',
                                'Keagamaan' => 'bg-teal-100 text-teal-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <article class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg {{ $badgeColor }}">
                                        {{ $bidangLabel }} • {{ $tingkatLabel }}
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                        {{ $item->jenis_ajang ?? 'Ajang Kompetisi' }}
                                    </span>
                                </div>
                                <div class="inline-block text-xs font-extrabold text-[#0B3B8C] bg-blue-50/80 px-2.5 py-0.5 rounded mb-2">
                                    <i class="fa-solid fa-award text-amber-500 mr-1"></i>{{ $item->capaian }}
                                </div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug mb-1">
                                    {{ $item->cabang_lomba }} — {{ $item->ajang->nama_ajang }}
                                </h3>
                                <p class="text-xs text-slate-500 mb-4 line-clamp-1">
                                    <i class="fa-solid fa-building-columns mr-1"></i>{{ $item->ajang->penyelenggara }}
                                </p>
                            </div>

                            <div class="pt-3.5 border-t border-slate-100">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div>
                                        <p class="font-bold text-sm text-slate-900">{{ $item->user->nama_lengkap }}</p>
                                        <p class="text-[11px] text-slate-500">
                                            NISN: {{ $item->user->nomor_induk }} @if ($item->user->kelas) • Kelas {{ $item->user->kelas }} @endif
                                        </p>
                                    </div>
                                    <a href="{{ route('public.verifikasi', $item->kode_tiket) }}" class="text-xs font-bold text-[#1565C0] hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                                        Verifikasi <i class="fa-solid fa-qrcode ml-1"></i>
                                    </a>
                                </div>
                                <div class="flex items-center justify-between">
                                    @if ($item->sinkronSimt?->status_nasional === 'terdaftar' || $item->kategori_kurasi === 'Terkurasi Puspresnas')
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-circle-check"></i> Terkurasi Puspresnas
                                        </span>
                                    @elseif ($item->kategori_kurasi === 'Ajang Talenta Kemendikdasmen')
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            <i class="fa-solid fa-award"></i> Ajang Talenta Kemendikdasmen
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                            <i class="fa-solid fa-check-double"></i> Terkurasi Sekolah
                                        </span>
                                    @endif
                                    <span class="text-[10px] font-mono text-slate-400">{{ $item->kode_tiket }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $prestasi->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
