<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Perbaiki Pengajuan — {{ $prestasi->kode_tiket }}</h2>
    </x-slot>

    @php
        $isKhusus = in_array($prestasi->capaian, $capaianKhususList, true);
        $initialCapaian = old('capaian', $isKhusus ? $capaianKhususGroup : $prestasi->capaian);
        $initialCapaianKhusus = old('capaian_khusus', $isKhusus ? $prestasi->capaian : '');
        $initialAnggota = old('anggota_tim', $prestasi->anggota_tim);
        if (! is_array($initialAnggota) || count($initialAnggota) === 0) {
            $initialAnggota = [''];
        }
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($prestasi->catatan_revisi)
                <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <strong>Catatan Revisi:</strong> {{ $prestasi->catatan_revisi }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8" x-data="prestasiEditForm()">
                <form method="POST" action="{{ route('siswa.prestasi.update', $prestasi) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="ajang_id" value="Nama Ajang" />
                        <select id="ajang_id" name="ajang_id" @change="onAjangChange($event)" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($ajangList as $a)
                                <option value="{{ $a->id }}" data-bidang="{{ $a->bidang }}" data-tingkat="{{ $a->tingkat }}" @selected(old('ajang_id', $prestasi->ajang_id) == $a->id)>
                                    {{ $a->nama_ajang }} — {{ $a->bidang }} ({{ $a->tingkat }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('ajang_id')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="pembagian_lomba" value="Pembagian Lomba" />
                            <select id="pembagian_lomba" name="pembagian_lomba" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                @foreach ($pembagianLombaList as $p)
                                    <option value="{{ $p }}" @selected(old('pembagian_lomba', $prestasi->pembagian_lomba ?? 'Murid / Peserta Didik / Siswa') === $p)>{{ $p }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('pembagian_lomba')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="rumpun_talenta" value="Rumpun Talenta" />
                            <select id="rumpun_talenta" name="rumpun_talenta" x-model="rumpun" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">-- Pilih Rumpun Talenta --</option>
                                @foreach ($bidangList as $b)
                                    <option value="{{ $b }}" @selected(old('rumpun_talenta', $prestasi->rumpun_talenta) === $b)>{{ $b }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('rumpun_talenta')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="jenis_ajang" value="Ajang Kompetisi" />
                            <select id="jenis_ajang" name="jenis_ajang" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                @foreach ($jenisAjangList as $j)
                                    <option value="{{ $j }}" @selected(old('jenis_ajang', $prestasi->jenis_ajang ?? 'Ajang Kompetisi') === $j)>{{ $j }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('jenis_ajang')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="tingkat_prestasi" value="Tingkatan Prestasi" />
                            <select id="tingkat_prestasi" name="tingkat_prestasi" x-model="tingkat" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">-- Pilih Tingkatan --</option>
                                @foreach ($tingkatList as $t)
                                    <option value="{{ $t }}" @selected(old('tingkat_prestasi', $prestasi->tingkat_prestasi) === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tingkat_prestasi')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="kategori_kurasi" value="Status Kurasi" />
                        <select id="kategori_kurasi" name="kategori_kurasi" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($kategoriKurasiList as $k)
                                <option value="{{ $k }}" @selected(old('kategori_kurasi', $prestasi->kategori_kurasi ?? 'Terkurasi Sekolah') === $k)>{{ $k }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">
                            Jika berstatus <strong>Terkurasi Sekolah</strong> dan kemudian terdaftar ke Puspresnas (SIMT), status akan otomatis menjadi <strong>Terkurasi Puspresnas</strong>.
                        </p>
                        <x-input-error :messages="$errors->get('kategori_kurasi')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="cabang_lomba" value="Cabang Lomba" />
                        <x-text-input id="cabang_lomba" name="cabang_lomba" type="text" class="mt-1 block w-full" :value="old('cabang_lomba', $prestasi->cabang_lomba)" required />
                        <x-input-error :messages="$errors->get('cabang_lomba')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="capaian" value="Capaian / Juara" />
                            <select id="capaian" name="capaian" x-model="capaian" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                @foreach ($capaianList as $c)
                                    <option value="{{ $c }}" @selected($initialCapaian === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('capaian')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="kepesertaan" value="Kepesertaan" />
                            <select id="kepesertaan" name="kepesertaan" x-model="kepesertaan" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="Individu">Individu</option>
                                <option value="Beregu/Tim">Beregu/Tim</option>
                            </select>
                            <x-input-error :messages="$errors->get('kepesertaan')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="tanggal_sertifikat" value="Tanggal Sertifikat" />
                            <x-text-input id="tanggal_sertifikat" name="tanggal_sertifikat" type="date" class="mt-1 block w-full" :value="old('tanggal_sertifikat', $prestasi->tanggal_sertifikat->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('tanggal_sertifikat')" class="mt-1" />
                        </div>
                    </div>

                    <div x-show="capaian === @js($capaianKhususGroup)" x-cloak class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                        <x-input-label for="capaian_khusus" value="Pilih Jenis Penghargaan / Juara Harapan" />
                        <select id="capaian_khusus" name="capaian_khusus" :required="capaian === @js($capaianKhususGroup)" class="mt-1 block w-full rounded-lg border-amber-300 bg-white text-sm">
                            <option value="">-- Pilih Penghargaan --</option>
                            @foreach ($capaianKhususList as $ck)
                                <option value="{{ $ck }}" @selected($initialCapaianKhusus === $ck)>{{ $ck }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('capaian_khusus')" class="mt-1" />
                    </div>

                    <div x-show="kepesertaan === 'Beregu/Tim'" x-cloak class="space-y-4 p-4 rounded-xl bg-indigo-50/70 border border-indigo-200">
                        <p class="text-sm font-bold text-indigo-900">Data Kepesertaan Tim</p>

                        <div>
                            <x-input-label for="ketua_tim" value="Nama Ketua Tim" />
                            <x-text-input id="ketua_tim" name="ketua_tim" type="text" list="daftar-siswa-list" class="mt-1 block w-full bg-white" :value="old('ketua_tim', $prestasi->ketua_tim ?? auth()->user()->nama_lengkap)" x-bind:required="kepesertaan === 'Beregu/Tim'" />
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
                                        class="block w-full rounded-lg border-slate-300 bg-white shadow-sm text-sm"
                                        :placeholder="'Nama Anggota ' + (index + 1)">
                                    <button type="button" @click="removeAnggota(index)" x-show="anggota.length > 1"
                                        class="px-2.5 py-2 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-semibold">
                                        Hapus
                                    </button>
                                </div>
                            </template>
                            <datalist id="daftar-siswa-list">
                                @foreach ($daftarSiswa as $ds)
                                    <option value="{{ $ds->nama_lengkap }}">{{ $ds->nomor_induk }}{{ $ds->kelas ? ' • Kelas '.$ds->kelas : '' }}</option>
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-4 space-y-3">
                        <p class="text-xs text-slate-500">Biarkan kosong jika tidak mengganti berkas.</p>
                        <div>
                            <x-input-label for="file_sertifikat" value="Ganti File Sertifikat (PDF/JPG/PNG, maks 2MB)" />
                            <input id="file_sertifikat" name="file_sertifikat" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
                        </div>
                        <div>
                            <x-input-label for="file_sk" value="Ganti File SK (Opsional)" />
                            <input id="file_sk" name="file_sk" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
                        </div>
                        <div>
                            <x-input-label for="foto_kegiatan" value="Ganti Foto Kegiatan (Opsional)" />
                            <input id="foto_kegiatan" name="foto_kegiatan" type="file" accept=".jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('siswa.prestasi.show', $prestasi) }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
                        <x-primary-button class="bg-indigo-700 hover:bg-indigo-800">Kirim Ulang Pengajuan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function prestasiEditForm() {
            const validRumpun = @json($bidangList);
            const validTingkat = @json($tingkatList);

            return {
                kepesertaan: @json(old('kepesertaan', $prestasi->kepesertaan)),
                anggota: @json(array_values($initialAnggota)),
                capaian: @json($initialCapaian),
                rumpun: @json(old('rumpun_talenta', $prestasi->rumpun_talenta ?: ($prestasi->ajang->bidang ?? ''))),
                tingkat: @json(old('tingkat_prestasi', $prestasi->tingkat_prestasi ?: ($prestasi->ajang->tingkat ?? ''))),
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
