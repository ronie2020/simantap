<nav x-data="{ open: false }" class="bg-[#0B3B8C] border-b border-white/10 text-white sticky top-0 z-30 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 gap-3">
            <div class="flex items-center min-w-0">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#0B3B8C] flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.73V17c0 2.21 3.13 4 7 4s7-1.79 7-4v-4.27l-7 3.82-7-3.82z"/>
                            </svg>
                        </div>
                        <div class="leading-tight hidden sm:block whitespace-nowrap">
                            <span class="font-display font-extrabold text-white tracking-tight block">SIMANTAP</span>
                            <span class="text-[10px] text-blue-200 uppercase tracking-wider block">SMPN 3 Lakbok</span>
                        </div>
                    </a>
                </div>

                <div class="hidden sm:ms-5 sm:flex sm:items-center sm:gap-1">
                    <a href="{{ route('dashboard') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                        Dasbor
                    </a>

                    <a href="{{ route('siswa.prestasi.index') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap transition {{ request()->routeIs('siswa.prestasi.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                        Prestasi Saya
                    </a>

                    @hasanyrole('pembina|kurator|admin')
                        <a href="{{ route('verifikasi.index') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap transition {{ request()->routeIs('verifikasi.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Verifikasi
                        </a>
                    @endhasanyrole

                    @hasanyrole('admin|kurator')
                        <a href="{{ route('admin.ajang.index') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap transition {{ request()->routeIs('admin.ajang.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Master Ajang
                        </a>
                        <a href="{{ route('admin.simt.index') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap transition {{ request()->routeIs('admin.simt.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Sinkron SIMT
                        </a>
                        <a href="{{ route('admin.siswa.index') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap transition {{ request()->routeIs('admin.siswa.*') ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10' }}">
                            Kelola Akun
                        </a>
                    @endhasanyrole

                    <a href="{{ route('public.index') }}" class="px-2.5 py-2 rounded-lg text-xs font-semibold tracking-wide whitespace-nowrap text-blue-100 hover:bg-white/10 transition">
                        Portal Publik
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center gap-2 shrink-0">
                @php
                    $unreadNotifs = Auth::user()->unreadNotifications()->take(8)->get();
                    $unreadCount = Auth::user()->unreadNotifications()->count();
                @endphp

                <div class="relative shrink-0" x-data="{ notifOpen: false }">
                    <button type="button" @click="notifOpen = ! notifOpen" @click.away="notifOpen = false"
                        class="relative w-9 h-9 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white transition shrink-0" title="Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if ($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div x-show="notifOpen" x-cloak
                        class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200 text-slate-800 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                            <span class="text-xs font-bold text-slate-700">Notifikasi ({{ $unreadCount }})</span>
                            @if ($unreadCount > 0)
                                <form method="POST" action="{{ route('notifikasi.bacaSemua') }}">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-semibold text-indigo-700 hover:underline">Tandai semua dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse ($unreadNotifs as $notif)
                                <a href="{{ route('notifikasi.baca', $notif->id) }}" class="block px-4 py-3 hover:bg-indigo-50/50 transition">
                                    <p class="text-xs font-bold text-slate-900">{{ $notif->data['judul'] ?? 'Pembaruan Prestasi' }}</p>
                                    <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-2">{{ $notif->data['pesan'] ?? '' }}</p>
                                    <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">
                                    Tidak ada notifikasi baru.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <span class="hidden lg:inline-flex items-center whitespace-nowrap shrink-0 text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-400 text-slate-900">
                    {{ Auth::user()->role_label }}
                </span>

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-white/20 text-xs leading-4 font-semibold rounded-xl text-white bg-white/10 hover:bg-white/20 focus:outline-none transition whitespace-nowrap">
                            <span class="max-w-[170px] truncate">{{ Auth::user()->nama_lengkap }}</span>
                            <div class="ms-1.5 shrink-0">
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
            <a href="{{ route('admin.siswa.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10">Kelola Akun</a>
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
