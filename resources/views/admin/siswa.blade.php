<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Manajemen & Impor Massal Akun Siswa (Dapodik)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="font-bold text-slate-900">Impor Akun Siswa dari Excel / CSV</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Gunakan header kolom: <code class="bg-slate-100 px-1 rounded">nisn</code>, <code class="bg-slate-100 px-1 rounded">nama_lengkap</code>, <code class="bg-slate-100 px-1 rounded">kelas</code>, <code class="bg-slate-100 px-1 rounded">bidang_minat</code> (opsional), <code class="bg-slate-100 px-1 rounded">email</code> (opsional). Kata sandi awal otomatis memakai NISN.
                </p>
                <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    @csrf
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required class="text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                    <x-primary-button class="bg-indigo-700 hover:bg-indigo-800">Impor Sekarang</x-primary-button>
                </form>
                <x-input-error :messages="$errors->get('file_excel')" class="mt-2" />
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">NISN</th>
                                <th class="px-6 py-3">Nama Lengkap</th>
                                <th class="px-6 py-3">Kelas</th>
                                <th class="px-6 py-3">Bidang Minat</th>
                                <th class="px-6 py-3">SSO ID</th>
                                <th class="px-6 py-3 text-center">Pengajuan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($siswaList as $siswa)
                                <tr>
                                    <td class="px-6 py-3 font-mono text-xs font-semibold">{{ $siswa->nomor_induk }}</td>
                                    <td class="px-6 py-3 font-medium text-slate-900">{{ $siswa->nama_lengkap }}</td>
                                    <td class="px-6 py-3">{{ $siswa->kelas ?? '-' }}</td>
                                    <td class="px-6 py-3">{{ $siswa->bidang_minat ?? '-' }}</td>
                                    <td class="px-6 py-3 text-xs text-slate-400">{{ $siswa->sso_id ?? 'Belum tertaut' }}</td>
                                    <td class="px-6 py-3 text-center">{{ $siswa->pengajuan_prestasi_count }}</td>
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
