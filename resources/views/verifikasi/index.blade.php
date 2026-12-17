<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="font-bold text-xl text-slate-900">Antrean Verifikasi Pembina & Kurator</h2>
            <form method="GET" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Default sesuai peran</option>
                    <option value="menunggu_pembina" @selected($statusFilter === 'menunggu_pembina')>Menunggu Pembina</option>
                    <option value="menunggu_kurator" @selected($statusFilter === 'menunggu_kurator')>Menunggu Kurator</option>
                    <option value="terkurasi" @selected($statusFilter === 'terkurasi')>Terkurasi</option>
                    <option value="perlu_revisi" @selected($statusFilter === 'perlu_revisi')>Perlu Revisi</option>
                </select>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Tiket</th>
                                <th class="px-6 py-3">Siswa</th>
                                <th class="px-6 py-3">Ajang & Cabang</th>
                                <th class="px-6 py-3">Tingkat / Capaian</th>
                                <th class="px-6 py-3">Status Kurasi</th>
                                <th class="px-6 py-3">Tahap</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($antrean as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-mono text-xs font-semibold">{{ $item->kode_tiket }}</td>
                                    <td class="px-6 py-3">
                                        <p class="font-semibold text-slate-900">{{ $item->user->nama_lengkap }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->user->nomor_induk }} • {{ $item->user->kelas ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3">
                                        <p class="font-medium text-slate-900">{{ $item->cabang_lomba }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->ajang->nama_ajang }}</p>
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="font-medium">{{ $item->capaian }}</span>
                                        <span class="block text-xs text-slate-500">{{ $item->tingkat_label }} • {{ $item->rumpun_label }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-xs font-semibold text-indigo-700">{{ $item->kategori_kurasi_label }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full border {{ $item->status_badge_class }}">
                                            {{ $item->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('verifikasi.show', $item) }}" class="px-3 py-1.5 rounded-lg bg-indigo-700 text-white text-xs font-semibold hover:bg-indigo-800">
                                            Periksa
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-400">Tidak ada berkas dalam antrean ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $antrean->links() }}</div>
        </div>
    </div>
</x-app-layout>
