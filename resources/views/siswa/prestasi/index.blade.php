<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-bold text-xl text-slate-900">Prestasi Saya</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('siswa.prestasi.cv') }}" class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Unduh CV PDF (QR Code)
                </a>
                <a href="{{ route('siswa.prestasi.create') }}" class="px-4 py-2 bg-indigo-700 text-white rounded-lg text-sm font-semibold hover:bg-indigo-800">
                    + Ajukan Prestasi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Tiket</th>
                                <th class="px-6 py-3">Ajang & Cabang</th>
                                <th class="px-6 py-3">Tingkat / Capaian</th>
                                <th class="px-6 py-3 text-center">Poin</th>
                                <th class="px-6 py-3">Status Kurasi</th>
                                <th class="px-6 py-3">SIMT</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($prestasi as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-mono text-xs font-semibold text-slate-700">{{ $item->kode_tiket }}</td>
                                    <td class="px-6 py-3">
                                        <p class="font-semibold text-slate-900">{{ $item->cabang_lomba }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->ajang->nama_ajang }}</p>
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="block text-slate-800 font-medium">{{ $item->capaian }}</span>
                                        <span class="text-xs text-slate-500">{{ $item->ajang->tingkat }} • {{ $item->ajang->bidang }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-center font-bold text-indigo-700">{{ $item->poin }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full border {{ $item->status_badge_class }}">
                                            {{ $item->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-xs text-slate-600">
                                        {{ $item->sinkronSimt?->status_label ?? '-' }}
                                        @if ($item->sinkronSimt?->nomor_registrasi_kr)
                                            <span class="block font-mono text-emerald-700">{{ $item->sinkronSimt->nomor_registrasi_kr }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('siswa.prestasi.show', $item) }}" class="text-indigo-700 font-semibold hover:underline text-xs">Detail</a>
                                        @if (in_array($item->status_kurasi, ['perlu_revisi', 'menunggu_pembina']))
                                            <a href="{{ route('siswa.prestasi.edit', $item) }}" class="text-amber-700 font-semibold hover:underline text-xs">Edit</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                        Belum ada prestasi yang diajukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">{{ $prestasi->links() }}</div>
        </div>
    </div>
</x-app-layout>
