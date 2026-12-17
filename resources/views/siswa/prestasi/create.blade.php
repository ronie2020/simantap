<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Ajukan Prestasi Baru</h2>
    </x-slot>

    @php
        $initialAnggota = old('anggota_tim');
        if (! is_array($initialAnggota) || count($initialAnggota) === 0) {
            $initialAnggota = [''];
        }
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8" x-data="prestasiForm()">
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
                        <select id="ajang_id" name="ajang_id" @change="onAjangChange($event)" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Pilih Ajang --</option>
                            @foreach ($ajangList as $a)
                                <option value="{{ $a->id }}" data-bidang="{{ $a->bidang }}" data-tingkat="{{ $a->tingkat }}" @selected(old('ajang_id') == $a->id)>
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
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="pembagian_lomba" value="Pembagian Lomba" />
                            <select id="pembagian_lomba" name="pembagian_lomba" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                @foreach ($pembagianLombaList as $p)
                                    <option value="{{ $p }}" @selected(old('pembagian_lomba', 'Murid / Peserta Didik / Siswa') === $p)>{{ $p }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('pembagian_lomba')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="rumpun_talenta" value="Rumpun Talenta" />
                            <select id="rumpun_talenta" name="rumpun_talenta" x-model="rumpun" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Rumpun Talenta --</option>
                                @foreach ($bidangList as $b)
                                    <option value="{{ $b }}" @selected(old('rumpun_talenta') === $b)>{{ $b }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('rumpun_talenta')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="jenis_ajang" value="Ajang Kompetisi" />
                            <select id="jenis_ajang" name="jenis_ajang" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                @foreach ($jenisAjangList as $j)
                                    <option value="{{ $j }}" @selected(old('jenis_ajang', 'Ajang Kompetisi') === $j)>{{ $j }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('jenis_ajang')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="tingkat_prestasi" value="Tingkatan Prestasi" />
                            <select id="tingkat_prestasi" name="tingkat_prestasi" x-model="tingkat" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Tingkatan --</option>
                                @foreach ($tingkatList as $t)
                                    <option value="{{ $t }}" @selected(old('tingkat_prestasi') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tingkat_prestasi')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="kategori_kurasi" value="Status Kurasi" />
                        <select id="kategori_kurasi" name="kategori_kurasi" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach ($kategoriKurasiList as $k)
                                <option value="{{ $k }}" @selected(old('kategori_kurasi', 'Terkurasi Sekolah') === $k)>{{ $k }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">
                            Jika awalnya berstatus <strong>Terkurasi Sekolah</strong> dan kemudian diajukan serta terdaftar ke Puspresnas (SIMT), status kurasi data siswa akan otomatis berubah menjadi <strong>Terkurasi Puspresnas</strong>.
                        </p>
                        <x-input-error :messages="$errors->get('kategori_kurasi')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="cabang_lomba" value="Cabang Lomba" />
                        <x-text-input id="cabang_lomba" name="cabang_lomba" type="text" class="mt-1 block w-full" :value="old('cabang_lomba')" required placeholder="Contoh: Matematika, Menyanyi Solo, Pencak Silat" />
                        <x-input-error :messages="$errors->get('cabang_lomba')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="capaian" value="Capaian / Juara" />
                            <select id="capaian" name="capaian" x-model="capaian" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                @foreach ($capaianList as $c)
                                    <option value="{{ $c }}" @selected(old('capaian', 'Juara 1') === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('capaian')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="kepesertaan" value="Kepesertaan" />
                            <select id="kepesertaan" name="kepesertaan" x-model="kepesertaan" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="Individu">Individu</option>
                                <option value="Beregu/Tim">Beregu/Tim</option>
                            </select>
                            <x-input-error :messages="$errors->get('kepesertaan')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="tanggal_sertifikat" value="Tanggal Sertifikat" />
                            <x-text-input id="tanggal_sertifikat" name="tanggal_sertifikat" type="date" class="mt-1 block w-full" :value="old('tanggal_sertifikat', now()->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('tanggal_sertifikat')" class="mt-1" />
                        </div>
                    </div>

                    <div x-show="capaian === @js($capaianKhususGroup)" x-cloak class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                        <x-input-label for="capaian_khusus" value="Pilih Jenis Penghargaan / Juara Harapan" />
                        <select id="capaian_khusus" name="capaian_khusus" :required="capaian === @js($capaianKhususGroup)" class="mt-1 block w-full rounded-lg border-amber-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Pilih Penghargaan --</option>
                            @foreach ($capaianKhususList as $ck)
                                <option value="{{ $ck }}" @selected(old('capaian_khusus') === $ck)>{{ $ck }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('capaian_khusus')" class="mt-1" />
                    </div>

                    <div x-show="kepesertaan === 'Beregu/Tim'" x-cloak class="space-y-4 p-4 rounded-xl bg-indigo-50/70 border border-indigo-200">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-bold text-indigo-900">Data Kepesertaan Tim</p>
                            <span class="text-xs text-indigo-700">Masukkan Ketua Tim terlebih dahulu, lalu anggota tim</span>
                        </div>

                        <div>
                            <x-input-label for="ketua_tim" value="Nama Ketua Tim" />
                            <x-text-input id="ketua_tim" name="ketua_tim" type="text" list="daftar-siswa-list" class="mt-1 block w-full bg-white" :value="old('ketua_tim', auth()->user()->nama_lengkap)" x-bind:required="kepesertaan === 'Beregu/Tim'" placeholder="Masukkan atau pilih nama ketua tim" />
                            <x-input-error :messages="$errors->get('ketua_tim')" class="mt-1" />
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <x-input-label value="Nama-Nama Anggota Tim" />
                                <button type="button" @click="addAnggota()" class="px-3 py-1 rounded-lg bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-semibold">
                                    + Tambah Anggota
                                </button>
                            </div>
                            <template x-for="(nama, index) in anggota" :key="index">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="anggota_tim[]" list="daftar-siswa-list" x-model="anggota[index]"
                                        class="block w-full rounded-lg border-slate-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                        :placeholder="'Nama Anggota ' + (index + 1)">
                                    <button type="button" @click="removeAnggota(index)" x-show="anggota.length > 1"
                                        class="px-2.5 py-2 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-semibold">
                                        Hapus
                                    </button>
                                </div>
                            </template>
                            <p class="text-[11px] text-indigo-700">Tips: pilih nama siswa yang terdaftar agar prestasi tim otomatis terhubung ke portofolio &amp; CV mereka.</p>
                            <datalist id="daftar-siswa-list">
                                @foreach ($daftarSiswa as $ds)
                                    <option value="{{ $ds->nama_lengkap }}">{{ $ds->nomor_induk }}{{ $ds->kelas ? ' • Kelas '.$ds->kelas : '' }}</option>
                                @endforeach
                            </datalist>
                            <x-input-error :messages="$errors->get('anggota_tim')" class="mt-1" />
                            <x-input-error :messages="$errors->get('anggota_tim.*')" class="mt-1" />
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

    <script>
        function prestasiForm() {
            const validRumpun = @json($bidangList);
            const validTingkat = @json($tingkatList);

            return {
                mode: @json(old('ajang_mode', 'pilih')),
                kepesertaan: @json(old('kepesertaan', 'Individu')),
                anggota: @json(array_values($initialAnggota)),
                capaian: @json(old('capaian', 'Juara 1')),
                rumpun: @json(old('rumpun_talenta', '')),
                tingkat: @json(old('tingkat_prestasi', '')),
                addAnggota() {
                    this.anggota.push('');
                },
                removeAnggota(idx) {
                    if (this.anggota.length > 1) {
                        this.anggota.splice(idx, 1);
                    }
                },
                onAjangChange(event) {
                    const opt = event.target.options[event.target.selectedIndex];
                    if (!opt || !opt.value) return;
                    const bidang = opt.dataset.bidang || '';
                    const tingkat = opt.dataset.tingkat || '';
                    if (validRumpun.includes(bidang)) {
                        this.rumpun = bidang;
                    }
                    if (validTingkat.includes(tingkat)) {
                        this.tingkat = tingkat;
                    }
                }
            };
        }
    </script>
</x-app-layout>
