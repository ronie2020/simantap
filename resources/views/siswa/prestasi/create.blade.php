<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Ajukan Prestasi Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8" x-data="{ mode: '{{ old('ajang_mode', 'pilih') }}' }">
                <form method="POST" action="{{ route('siswa.prestasi.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label value="Pilih Sumber Ajang Lomba" />
                        <div class="mt-2 grid grid-cols-2 gap-3">
                            <label class="cursor-pointer border rounded-xl p-3 flex items-center gap-2 text-sm font-medium" :class="mode === 'pilih' ? 'border-indigo-600 bg-indigo-50 text-indigo-800' : 'border-slate-200 text-slate-600'">
                                <input type="radio" name="ajang_mode" value="pilih" x-model="mode" class="text-indigo-600">
                                Pilih dari Daftar Resmi
                            </label>
                            <label class="cursor-pointer border rounded-xl p-3 flex items-center gap-2 text-sm font-medium" :class="mode === 'baru' ? 'border-indigo-600 bg-indigo-50 text-indigo-800' : 'border-slate-200 text-slate-600'">
                                <input type="radio" name="ajang_mode" value="baru" x-model="mode" class="text-indigo-600">
                                Usulkan Ajang Baru
                            </label>
                        </div>
                    </div>

                    <div x-show="mode === 'pilih'" x-cloak>
                        <x-input-label for="ajang_id" value="Nama Ajang Resmi" />
                        <select id="ajang_id" name="ajang_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Pilih Ajang --</option>
                            @foreach ($ajangList as $a)
                                <option value="{{ $a->id }}" @selected(old('ajang_id') == $a->id)>
                                    {{ $a->nama_ajang }} — {{ $a->bidang }} ({{ $a->tingkat }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('ajang_id')" class="mt-1" />
                    </div>

                    <div x-show="mode === 'baru'" x-cloak class="space-y-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <p class="text-xs font-semibold text-slate-600">Usulan ajang baru akan diperiksa oleh Operator/Admin.</p>
                        <div>
                            <x-input-label for="nama_ajang_baru" value="Nama Ajang Lomba" />
                            <x-text-input id="nama_ajang_baru" name="nama_ajang_baru" type="text" class="mt-1 block w-full" :value="old('nama_ajang_baru')" />
                            <x-input-error :messages="$errors->get('nama_ajang_baru')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="penyelenggara_baru" value="Penyelenggara" />
                            <x-text-input id="penyelenggara_baru" name="penyelenggara_baru" type="text" class="mt-1 block w-full" :value="old('penyelenggara_baru')" />
                            <x-input-error :messages="$errors->get('penyelenggara_baru')" class="mt-1" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <x-input-label for="bidang_baru" value="Bidang" />
                                <select id="bidang_baru" name="bidang_baru" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                    @foreach ($bidangList as $b)
                                        <option value="{{ $b }}" @selected(old('bidang_baru') === $b)>{{ $b }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="tingkat_baru" value="Tingkat" />
                                <select id="tingkat_baru" name="tingkat_baru" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                    @foreach ($tingkatList as $t)
                                        <option value="{{ $t }}" @selected(old('tingkat_baru') === $t)>{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="cabang_lomba" value="Cabang Lomba" />
                        <x-text-input id="cabang_lomba" name="cabang_lomba" type="text" class="mt-1 block w-full" :value="old('cabang_lomba')" required placeholder="Contoh: Matematika, Menyanyi Solo, Pencak Silat" />
                        <x-input-error :messages="$errors->get('cabang_lomba')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="capaian" value="Capaian / Juara" />
                            <select id="capaian" name="capaian" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                @foreach ($capaianList as $c)
                                    <option value="{{ $c }}" @selected(old('capaian') === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="kepesertaan" value="Kepesertaan" />
                            <select id="kepesertaan" name="kepesertaan" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="Individu" @selected(old('kepesertaan') === 'Individu')>Individu</option>
                                <option value="Beregu/Tim" @selected(old('kepesertaan') === 'Beregu/Tim')>Beregu/Tim</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="tanggal_sertifikat" value="Tanggal Sertifikat" />
                            <x-text-input id="tanggal_sertifikat" name="tanggal_sertifikat" type="date" class="mt-1 block w-full" :value="old('tanggal_sertifikat', now()->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('tanggal_sertifikat')" class="mt-1" />
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-5 space-y-4">
                        <p class="text-sm font-bold text-slate-800">Unggah Berkas Bukti (Maks. 2MB per file)</p>

                        <div>
                            <x-input-label for="file_sertifikat" value="File Sertifikat / Piagam (Wajib — PDF, JPG, PNG)" />
                            <input id="file_sertifikat" name="file_sertifikat" type="file" accept=".pdf,.jpg,.jpeg,.png" required
                                class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <x-input-error :messages="$errors->get('file_sertifikat')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="file_sk" value="File SK / Surat Tugas (Opsional — PDF, JPG, PNG)" />
                            <input id="file_sk" name="file_sk" type="file" accept=".pdf,.jpg,.jpeg,.png"
                                class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                            <x-input-error :messages="$errors->get('file_sk')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="foto_kegiatan" value="Foto Kegiatan / Dokumentasi (Opsional — JPG, PNG)" />
                            <input id="foto_kegiatan" name="foto_kegiatan" type="file" accept=".jpg,.jpeg,.png"
                                class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                            <x-input-error :messages="$errors->get('foto_kegiatan')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('siswa.prestasi.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:text-slate-900">Batal</a>
                        <x-primary-button class="bg-indigo-700 hover:bg-indigo-800">
                            Kirim Pengajuan
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
