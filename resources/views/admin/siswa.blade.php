<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Manajemen Akun &amp; Impor Siswa (Dapodik)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Tambah Akun Satuan (Siswa / Pembina / Kurator / Admin) -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h3 class="font-bold text-slate-900">Tambah Akun Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Mendukung pembuatan akun Siswa, Guru/Pembina, Kurator, Kepala Sekolah, maupun Tendik/Admin.</p>
                    <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        @csrf
                        <div>
                            <x-input-label for="new_nomor_induk" value="NISN / NIP" />
                            <x-text-input id="new_nomor_induk" name="nomor_induk" type="text" required class="mt-1 block w-full" placeholder="Contoh: 0091234570" />
                        </div>
                        <div>
                            <x-input-label for="new_nama_lengkap" value="Nama Lengkap" />
                            <x-text-input id="new_nama_lengkap" name="nama_lengkap" type="text" required class="mt-1 block w-full" placeholder="Nama lengkap pengguna" />
                        </div>
                        <div>
                            <x-input-label for="new_role" value="Peran / Role" />
                            <select id="new_role" name="role" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="siswa">Siswa</option>
                                <option value="pembina">Pembina / Guru</option>
                                <option value="kurator">Kurator / Wakasek</option>
                                <option value="admin">Admin / Operator SIMT</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="new_kelas" value="Kelas / Jabatan (Opsional)" />
                            <x-text-input id="new_kelas" name="kelas" type="text" class="mt-1 block w-full" placeholder="Contoh: 8A atau Kepala Sekolah" />
                        </div>
                        <div>
                            <x-input-label for="new_bidang_minat" value="Rumpun / Bidang Minat (Opsional)" />
                            <select id="new_bidang_minat" name="bidang_minat" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">-- Pilih Rumpun --</option>
                                @foreach ($bidangList as $b)
                                    <option value="{{ $b }}">{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="new_password" value="Kata Sandi (Default: NISN/NIP)" />
                            <x-text-input id="new_password" name="password" type="password" class="mt-1 block w-full" placeholder="Kosongkan = sama dengan NISN/NIP" />
                        </div>
                        <div class="sm:col-span-2 flex justify-end pt-1">
                            <x-primary-button class="bg-indigo-700 hover:bg-indigo-800">+ Tambah Akun</x-primary-button>
                        </div>
                    </form>
                </div>

                <!-- Impor Massal Siswa dari Excel / CSV -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">Impor Massal Siswa (Excel / CSV)</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Header kolom: <code class="bg-slate-100 px-1 rounded">nisn</code>, <code class="bg-slate-100 px-1 rounded">nama_lengkap</code>, <code class="bg-slate-100 px-1 rounded">kelas</code>, <code class="bg-slate-100 px-1 rounded">bidang_minat</code> (opsional), <code class="bg-slate-100 px-1 rounded">email</code> (opsional). Kata sandi awal otomatis memakai NISN.
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                        @csrf
                        <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                        <x-input-error :messages="$errors->get('file_excel')" class="mt-1" />
                        <x-primary-button class="bg-emerald-700 hover:bg-emerald-800 w-full justify-center">Impor Sekarang</x-primary-button>
                    </form>
                </div>
            </div>

            <!-- Filter & Pencarian Akun -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                    @foreach (['' => 'Semua Peran', 'siswa' => 'Siswa', 'pembina' => 'Pembina / Guru', 'kurator' => 'Kurator', 'admin' => 'Admin'] as $rKey => $rLabel)
                        <a href="{{ route('admin.siswa.index', array_filter(['role' => $rKey, 'q' => $q])) }}"
                           class="px-3 py-1.5 rounded-lg border {{ $roleFilter === $rKey ? 'bg-indigo-700 text-white border-indigo-700' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                            {{ $rLabel }}
                        </a>
                    @endforeach
                </div>
                <form method="GET" class="flex items-center gap-2">
                    @if ($roleFilter)
                        <input type="hidden" name="role" value="{{ $roleFilter }}">
                    @endif
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, NISN/NIP, kelas..." class="rounded-lg border-slate-300 text-xs w-56">
                    <button type="submit" class="px-3 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold">Cari</button>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">NISN / NIP</th>
                                <th class="px-5 py-3">Nama Lengkap</th>
                                <th class="px-5 py-3">Peran</th>
                                <th class="px-5 py-3">Kelas / Jabatan</th>
                                <th class="px-5 py-3 text-center">Pengajuan</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" x-data="{ editingId: null }">
                            @foreach ($siswaList as $u)
                                @php $primaryRole = $u->roles->first()?->name ?? 'siswa'; @endphp
                                <tr>
                                    <td class="px-5 py-3 font-mono text-xs font-semibold">{{ $u->nomor_induk }}</td>
                                    <td class="px-5 py-3 font-medium text-slate-900">
                                        {{ $u->nama_lengkap }}
                                        @if ($u->bidang_minat)
                                            <span class="block text-[11px] text-slate-400">{{ $u->bidang_minat }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3">
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            {{ $u->role_label }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3">{{ $u->kelas ?? '-' }}</td>
                                    <td class="px-5 py-3 text-center">{{ $u->pengajuan_prestasi_count }}</td>
                                    <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                                        <button type="button" @click="editingId = editingId === {{ $u->id }} ? null : {{ $u->id }}" class="text-xs font-semibold text-indigo-700 hover:underline">
                                            Edit
                                        </button>
                                        @if ($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus akun {{ $u->nama_lengkap }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                <tr x-show="editingId === {{ $u->id }}" x-cloak class="bg-slate-50">
                                    <td colspan="6" class="px-5 py-4">
                                        <form method="POST" action="{{ route('admin.users.update', $u) }}" class="grid grid-cols-1 sm:grid-cols-6 gap-2 items-end text-xs">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label class="block text-slate-500 mb-1">NISN/NIP</label>
                                                <input type="text" name="nomor_induk" value="{{ $u->nomor_induk }}" required class="w-full rounded-lg border-slate-300 text-xs">
                                            </div>
                                            <div>
                                                <label class="block text-slate-500 mb-1">Nama Lengkap</label>
                                                <input type="text" name="nama_lengkap" value="{{ $u->nama_lengkap }}" required class="w-full rounded-lg border-slate-300 text-xs">
                                            </div>
                                            <div>
                                                <label class="block text-slate-500 mb-1">Peran</label>
                                                <select name="role" class="w-full rounded-lg border-slate-300 text-xs">
                                                    <option value="siswa" @selected($primaryRole === 'siswa')>Siswa</option>
                                                    <option value="pembina" @selected($primaryRole === 'pembina')>Pembina / Guru</option>
                                                    <option value="kurator" @selected($primaryRole === 'kurator')>Kurator / Wakasek</option>
                                                    <option value="admin" @selected($primaryRole === 'admin')>Admin</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-slate-500 mb-1">Kelas/Jabatan</label>
                                                <input type="text" name="kelas" value="{{ $u->kelas }}" class="w-full rounded-lg border-slate-300 text-xs">
                                            </div>
                                            <div>
                                                <label class="block text-slate-500 mb-1">Reset Password (Opsional)</label>
                                                <input type="password" name="password" placeholder="Biarkan kosong" class="w-full rounded-lg border-slate-300 text-xs">
                                            </div>
                                            <div class="flex gap-2">
                                                <button type="submit" class="px-3 py-2 rounded-lg bg-indigo-700 text-white font-semibold">Simpan</button>
                                                <button type="button" @click="editingId = null" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600">Batal</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $siswaList->links() }}</div>
        </div>
    </div>
</x-app-layout>
