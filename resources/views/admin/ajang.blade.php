<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">Manajemen Master Ajang & Usulan Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="font-bold text-slate-900 mb-4">Tambah Master Ajang Resmi</h3>
                <form method="POST" action="{{ route('admin.ajang.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    @csrf
                    <div class="md:col-span-4">
                        <x-text-input name="nama_ajang" placeholder="Nama Ajang" required class="w-full text-sm" />
                    </div>
                    <div class="md:col-span-3">
                        <x-text-input name="penyelenggara" placeholder="Penyelenggara" required class="w-full text-sm" />
                    </div>
                    <div class="md:col-span-2">
                        <select name="bidang" required class="w-full rounded-md border-slate-300 text-sm">
                            @foreach ($bidangList as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <select name="tingkat" required class="w-full rounded-md border-slate-300 text-sm">
                            @foreach ($tingkatList as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-1">
                        <button type="submit" class="w-full h-full py-2 bg-indigo-700 text-white rounded-md text-sm font-semibold hover:bg-indigo-800">+</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Nama Ajang</th>
                                <th class="px-6 py-3">Penyelenggara</th>
                                <th class="px-6 py-3">Bidang / Tingkat</th>
                                <th class="px-6 py-3 text-center">Dipakai</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($ajangList as $ajang)
                                <tr>
                                    <td class="px-6 py-3 font-semibold text-slate-900">{{ $ajang->nama_ajang }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ $ajang->penyelenggara }}</td>
                                    <td class="px-6 py-3">{{ $ajang->bidang }} • {{ $ajang->tingkat }}</td>
                                    <td class="px-6 py-3 text-center">{{ $ajang->pengajuan_prestasi_count }}</td>
                                    <td class="px-6 py-3">
                                        @if ($ajang->is_verified)
                                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">Terverifikasi</span>
                                        @else
                                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">Usulan Baru</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <form method="POST" action="{{ route('admin.ajang.verify', $ajang) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-semibold px-3 py-1 rounded-lg border {{ $ajang->is_verified ? 'border-slate-300 text-slate-600' : 'border-emerald-600 bg-emerald-600 text-white' }}">
                                                {{ $ajang->is_verified ? 'Batalkan' : 'Setujui' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $ajangList->links() }}</div>
        </div>
    </div>
</x-app-layout>
