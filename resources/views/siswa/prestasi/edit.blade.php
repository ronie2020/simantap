<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Perbaiki Pengajuan — {{ $prestasi->kode_tiket }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($prestasi->catatan_revisi)
                <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <strong>Catatan Revisi:</strong> {{ $prestasi->catatan_revisi }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <form method="POST" action="{{ route('siswa.prestasi.update', $prestasi) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="ajang_id" value="Nama Ajang" />
                        <select id="ajang_id" name="ajang_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($ajangList as $a)
                                <option value="{{ $a->id }}" @selected(old('ajang_id', $prestasi->ajang_id) == $a->id)>
                                    {{ $a->nama_ajang }} — {{ $a->bidang }} ({{ $a->tingkat }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="cabang_lomba" value="Cabang Lomba" />
                        <x-text-input id="cabang_lomba" name="cabang_lomba" type="text" class="mt-1 block w-full" :value="old('cabang_lomba', $prestasi->cabang_lomba)" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="capaian" value="Capaian" />
                            <select id="capaian" name="capaian" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                @foreach ($capaianList as $c)
                                    <option value="{{ $c }}" @selected(old('capaian', $prestasi->capaian) === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="kepesertaan" value="Kepesertaan" />
                            <select id="kepesertaan" name="kepesertaan" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="Individu" @selected(old('kepesertaan', $prestasi->kepesertaan) === 'Individu')>Individu</option>
                                <option value="Beregu/Tim" @selected(old('kepesertaan', $prestasi->kepesertaan) === 'Beregu/Tim')>Beregu/Tim</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="tanggal_sertifikat" value="Tanggal Sertifikat" />
                            <x-text-input id="tanggal_sertifikat" name="tanggal_sertifikat" type="date" class="mt-1 block w-full" :value="old('tanggal_sertifikat', $prestasi->tanggal_sertifikat->format('Y-m-d'))" required />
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
</x-app-layout>
