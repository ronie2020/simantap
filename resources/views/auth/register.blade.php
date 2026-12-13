<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-bold text-slate-900">Pendaftaran Akun Siswa</h1>
        <p class="text-sm text-slate-500">Daftar menggunakan NISN aktif SMPN 3 Lakbok</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="nomor_induk" value="NISN" />
            <x-text-input id="nomor_induk" class="block mt-1 w-full" type="text" name="nomor_induk" :value="old('nomor_induk')" required autofocus placeholder="10 digit NISN" />
            <x-input-error :messages="$errors->get('nomor_induk')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="nama_lengkap" value="Nama Lengkap" />
            <x-text-input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" :value="old('nama_lengkap')" required />
            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-1" />
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-input-label for="kelas" value="Kelas" />
                <x-text-input id="kelas" class="block mt-1 w-full" type="text" name="kelas" :value="old('kelas')" placeholder="Mis: 8A" />
                <x-input-error :messages="$errors->get('kelas')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="bidang_minat" value="Bidang Minat" />
                <select id="bidang_minat" name="bidang_minat" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih --</option>
                    <option value="Sains" @selected(old('bidang_minat') === 'Sains')>Sains</option>
                    <option value="Seni" @selected(old('bidang_minat') === 'Seni')>Seni</option>
                    <option value="Olahraga" @selected(old('bidang_minat') === 'Olahraga')>Olahraga</option>
                    <option value="Lainnya" @selected(old('bidang_minat') === 'Lainnya')>Lainnya</option>
                </select>
                <x-input-error :messages="$errors->get('bidang_minat')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="Email (Opsional)" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-between pt-2">
            <a class="text-sm text-slate-600 hover:text-indigo-700 underline" href="{{ route('login') }}">
                Sudah punya akun?
            </a>
            <x-primary-button class="bg-indigo-700 hover:bg-indigo-800">
                Daftar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
