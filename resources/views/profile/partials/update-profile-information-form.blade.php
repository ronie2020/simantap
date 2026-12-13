<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Informasi Profil & Minat Bakat
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Perbarui data diri, kelas, dan bidang minat talenta kamu. NISN/NIP dikunci sebagai identitas utama siap-SSO.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="nomor_induk" value="NISN / NIP (Identitas Utama)" />
            <x-text-input id="nomor_induk" type="text" class="mt-1 block w-full bg-gray-100 text-gray-600" :value="$user->nomor_induk" disabled />
        </div>

        <div>
            <x-input-label for="nama_lengkap" value="Nama Lengkap" />
            <x-text-input id="nama_lengkap" name="nama_lengkap" type="text" class="mt-1 block w-full" :value="old('nama_lengkap', $user->nama_lengkap)" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('nama_lengkap')" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="kelas" value="Kelas" />
                <x-text-input id="kelas" name="kelas" type="text" class="mt-1 block w-full" :value="old('kelas', $user->kelas)" placeholder="Contoh: 8A" />
                <x-input-error class="mt-2" :messages="$errors->get('kelas')" />
            </div>

            <div>
                <x-input-label for="bidang_minat" value="Bidang Minat / Talenta" />
                <select id="bidang_minat" name="bidang_minat" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">-- Pilih Bidang --</option>
                    @foreach (['Sains', 'Seni', 'Olahraga', 'Lainnya'] as $bidang)
                        <option value="{{ $bidang }}" @selected(old('bidang_minat', $user->bidang_minat) === $bidang)>{{ $bidang }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('bidang_minat')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="Email (Opsional)" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan Perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm text-emerald-600 font-medium"
                >Profil berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
