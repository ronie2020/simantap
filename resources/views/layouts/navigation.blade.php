<nav x-data="{ open: false }" class="bg-[#0B3B8C] border-b border-white/10 text-white sticky top-0 z-30 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#0B3B8C] flex items-center justify-center font-bold text-lg shadow-sm">
                            <i class="fa-solid fa-graduation-cap text-base"></i>
                        </div>
                        <div class="leading-tight hidden sm:block">
                            <span class="font-display font-extrabold text-white tracking-tight block">SIMANTAP</span>
                            <span class="text-[10px] text-blue-200 uppercase tracking-wider block">SMPN 3 Lakbok</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-1 sm:-my-px sm:ms-7 sm:flex sm:items-center">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                        Dasbor
                    </a>

                    <a href="{{ route('siswa.prestasi.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide transition {{ request()->routeIs('siswa.prestasi.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                        Prestasi Saya
                    </a>

                    @hasanyrole('pembina|kurator|admin')
                        <a href="{{ route('verifikasi.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide transition {{ request()->routeIs('verifikasi.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Verifikasi
                        </a>
                    @endhasanyrole

                    @hasanyrole('admin|kurator')
                        <a href="{{ route('admin.ajang.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide transition {{ request()->routeIs('admin.ajang.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Master Ajang
                        </a>
                        <a href="{{ route('admin.simt.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide transition {{ request()->routeIs('admin.simt.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Sinkron SIMT
                        </a>
                        <a href="{{ route('admin.siswa.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide transition {{ request()->routeIs('admin.siswa.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Impor Siswa
                        </a>
                    @endhasanyrole

                    <a href="{{ route('public.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold tracking-wide text-blue-100 hover:bg-white/10 transition">
                        Portal Publik
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-400 text-slate-900">
                    {{ Auth::user()->role_label }}
                </span>

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-white/20 text-xs leading-4 font-semibold rounded-xl text-white bg-white/10 hover:bg-white/20 focus:outline-none transition">
                            <div>{{ Auth::user()->nama_lengkap }}</div>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-blue-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                            ID: {{ Auth::user()->nomor_induk }}
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil & Minat Bakat
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('siswa.prestasi.cv')">
                            Unduh CV Prestasi (PDF)
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-white hover:bg-white/10">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 bg-[#072A66] px-4 py-3 space-y-1">
        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white hover:bg-white/10">Dasbor</a>
        <a href="{{ route('siswa.prestasi.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Prestasi Saya</a>
        @hasanyrole('pembina|kurator|admin')
            <a href="{{ route('verifikasi.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Verifikasi</a>
        @endhasanyrole
        @hasanyrole('admin|kurator')
            <a href="{{ route('admin.ajang.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Master Ajang</a>
            <a href="{{ route('admin.simt.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Sinkron SIMT</a>
            <a href="{{ route('admin.siswa.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Impor Siswa</a>
        @endhasanyrole
        <a href="{{ route('public.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Portal Publik</a>
        <div class="pt-3 mt-2 border-t border-white/10 text-xs">
            <div class="font-bold text-white">{{ Auth::user()->nama_lengkap }}</div>
            <div class="text-blue-200">{{ Auth::user()->nomor_induk }} • {{ Auth::user()->role_label }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-amber-300 font-bold">Keluar</button>
            </form>
        </div>
    </div>
</nav>
