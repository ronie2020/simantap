<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SIMANTAP — Sistem Informasi Manajemen Talenta & Prestasi | SMPN 3 Lakbok')</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#F8FAFC] text-slate-800 selection:bg-blue-600 selection:text-white min-h-screen flex flex-col">
        <header x-data="{ open: false }" class="sticky top-0 z-40 bg-[#0B3B8C]/95 backdrop-blur-md border-b border-white/10 text-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 md:h-20">
                    <!-- Brand / Logo Kiri -->
                    <a href="{{ route('public.index') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-white flex items-center justify-center shadow-inner shrink-0">
                            <div class="relative flex items-center justify-center">
                                <i class="fa-solid fa-graduation-cap text-[#0B3B8C] text-xl"></i>
                                <span class="absolute -top-1.5 -right-2 w-3 h-3 bg-amber-400 rounded-full border-2 border-white"></span>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-display font-extrabold text-lg md:text-xl tracking-tight leading-none">SIMANTAP</span>
                                <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-wider bg-amber-400 text-slate-900 px-2 py-0.5 rounded-full">v1.0</span>
                            </div>
                            <p class="text-[11px] md:text-xs text-blue-200 font-medium tracking-wide">SMPN 3 LAKBOK • KAB. CIAMIS</p>
                        </div>
                    </a>

                    <!-- Menu Navigasi Desktop -->
                    <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                        <a href="{{ route('public.index') }}" class="px-3.5 py-2 rounded-lg text-xs xl:text-sm font-semibold tracking-wide transition-all {{ request()->routeIs('public.index') ? 'bg-white/15 text-white' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            BERANDA
                        </a>
                        <a href="{{ route('public.tentang') }}" class="px-3.5 py-2 rounded-lg text-xs xl:text-sm font-semibold tracking-wide transition-all {{ request()->routeIs('public.tentang') ? 'bg-white/15 text-white' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            TENTANG SIMANTAP
                        </a>
                        <a href="{{ route('public.kurasi') }}" class="px-3.5 py-2 rounded-lg text-xs xl:text-sm font-semibold tracking-wide transition-all {{ request()->routeIs('public.kurasi') ? 'bg-white/15 text-white' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            KURASI & AJANG
                        </a>
                        <a href="{{ route('public.klasemen') }}" class="px-3.5 py-2 rounded-lg text-xs xl:text-sm font-semibold tracking-wide transition-all {{ request()->routeIs('public.klasemen') ? 'bg-white/15 text-white' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            KLASEMEN & STATISTIK
                        </a>
                    </nav>

                    <!-- Tombol Masuk / Dasbor -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs sm:text-sm px-3.5 sm:px-4 py-2.5 rounded-xl shadow-lg shadow-amber-500/20 transition-all active:scale-95">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span>DASBOR</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs sm:text-sm px-3.5 sm:px-4 py-2.5 rounded-xl shadow-lg shadow-amber-500/20 transition-all active:scale-95">
                                <i class="fa-solid fa-user-shield"></i>
                                <span>MASUK</span>
                            </a>
                        @endauth

                        <button @click="open = !open" class="lg:hidden p-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white">
                            <i class="fa-solid fa-bars text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="open" x-cloak class="lg:hidden bg-[#072A66] border-t border-white/10 px-4 pt-2 pb-4 space-y-1">
                <a href="{{ route('public.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('public.index') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10' }}">BERANDA</a>
                <a href="{{ route('public.tentang') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('public.tentang') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10' }}">TENTANG SIMANTAP</a>
                <a href="{{ route('public.kurasi') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('public.kurasi') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10' }}">KURASI & AJANG</a>
                <a href="{{ route('public.klasemen') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('public.klasemen') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10' }}">KLASEMEN & STATISTIK</a>
            </div>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-[#062356] text-blue-200 border-t border-white/10 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-white/10">
                    <div>
                        <div class="flex items-center gap-2.5 text-white font-display font-extrabold text-lg mb-3">
                            <i class="fa-solid fa-graduation-cap text-amber-400"></i>
                            <span>SIMANTAP SMPN 3 LAKBOK</span>
                        </div>
                        <p class="text-xs text-blue-200/80 leading-relaxed">
                            Sistem Informasi Manajemen Talenta dan Prestasi Peserta Didik. Mengacu pada standar kurasi dan tata kelola data talenta Pusat Prestasi Nasional (Puspresnas) Kemendikdasmen.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white font-bold text-sm mb-3">Tautan Cepat</h4>
                        <ul class="space-y-2 text-xs">
                            <li><a href="{{ route('public.index') }}" class="hover:text-amber-300 transition">Cek Portofolio Siswa (NISN)</a></li>
                            <li><a href="{{ route('public.kurasi') }}" class="hover:text-amber-300 transition">Lacak Tiket Kurasi & Pengajuan</a></li>
                            <li><a href="{{ route('public.klasemen') }}" class="hover:text-amber-300 transition">Klasemen Poin Talenta Sekolah</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-amber-300 transition">Portal Login Siswa / Guru / Operator</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold text-sm mb-3">Identitas Satuan Pendidikan</h4>
                        <p class="text-xs text-blue-200/80 leading-relaxed">
                            <strong class="text-white">SMP Negeri 3 Lakbok</strong><br>
                            Kecamatan Lakbok, Kabupaten Ciamis, Provinsi Jawa Barat<br>
                            Terintegrasi dengan Pangkalan Data SIMT Kemendikdasmen
                        </p>
                    </div>
                </div>
                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-blue-300/70 gap-2">
                    <p>&copy; {{ now()->year }} SIMANTAP — SMPN 3 Lakbok. simantap.smpn3lakbok.sch.id</p>
                    <p>Dikembangkan untuk Penguatan Manajemen Talenta Sekolah</p>
                </div>
            </div>
        </footer>
    </body>
</html>
