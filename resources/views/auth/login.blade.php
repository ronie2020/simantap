<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-bold text-slate-900">Masuk ke SIMANTAP</h1>
        <p class="text-sm text-slate-500">Gunakan NISN (siswa) atau NIP/NUPTK (guru/operator)</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="nomor_induk" value="NISN / NIP" />
            <x-text-input id="nomor_induk" class="block mt-1 w-full" type="text" name="nomor_induk" :value="old('nomor_induk')" required autofocus autocomplete="username" placeholder="Contoh: 0091234567" />
            <x-input-error :messages="$errors->get('nomor_induk')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('register'))
                <a class="text-sm text-indigo-700 hover:underline" href="{{ route('register') }}">
                    Daftar Akun Siswa
                </a>
            @endif
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center py-2.5 bg-indigo-700 hover:bg-indigo-800">
                Masuk
            </x-primary-button>
        </div>
    </form>

    <div class="mt-5 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
        <p class="font-semibold text-slate-600">Akun Demo Lokal (password: <code class="bg-slate-100 px-1 rounded">password</code>):</p>
        <p>Siswa: <code class="bg-slate-100 px-1 rounded">0091234567</code> | Pembina: <code class="bg-slate-100 px-1 rounded">198503152010012003</code></p>
        <p>Kurator: <code class="bg-slate-100 px-1 rounded">197805122003121002</code> | Admin: <code class="bg-slate-100 px-1 rounded">198001012005011001</code></p>
    </div>
</x-guest-layout>
