<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Selamat datang, {{ $user->nama_lengkap }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    ID: {{ $user->nomor_induk }} @if ($user->kelas) • Kelas {{ $user->kelas }} @endif @if ($user->bidang_minat) • Minat: {{ $user->bidang_minat }} @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('siswa.prestasi.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    + Ajukan Prestasi
                </a>
                <a href="{{ route('siswa.prestasi.cv') }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg transition">
                    Cetak CV PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @hasanyrole('pembina|kurator|admin')
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-900">Ringkasan Antrean Kerja Sekolah</h3>
                        <a href="{{ route('verifikasi.index') }}" class="text-sm text-indigo-700 font-semibold hover:underline">Buka Antrean →</a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="rounded-xl p-4 bg-amber-50 border border-amber-200">
                            <p class="text-2xl font-extrabold text-amber-800">{{ $stats['menunggu_pembina'] }}</p>
                            <p class="text-xs text-amber-700 mt-1">Menunggu Pembina</p>
                        </div>
                        <div class="rounded-xl p-4 bg-sky-50 border border-sky-200">
                            <p class="text-2xl font-extrabold text-sky-800">{{ $stats['menunggu_kurator'] }}</p>
                            <p class="text-xs text-sky-700 mt-1">Menunggu Kurator</p>
                        </div>
                        <div class="rounded-xl p-4 bg-emerald-50 border border-emerald-200">
                            <p class="text-2xl font-extrabold text-emerald-800">{{ $stats['terkurasi'] }}</p>
                            <p class="text-xs text-emerald-700 mt-1">Terkurasi Resmi</p>
                        </div>
                        <div class="rounded-xl p-4 bg-indigo-50 border border-indigo-200">
                            <p class="text-2xl font-extrabold text-indigo-800">{{ $stats['simt_belum'] }}</p>
                            <p class="text-xs text-indigo-700 mt-1">Belum Sinkron SIMT</p>
                        </div>
                    </div>
                    @hasanyrole('admin|kurator')
                        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap gap-3 text-xs">
                            <a href="{{ route('admin.ajang.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold text-slate-700">
                                Usulan Ajang Menunggu: {{ $stats['ajang_pending'] }}
                            </a>
                            <a href="{{ route('admin.simt.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold text-slate-700">
                                Sudah Terdaftar SIMT: {{ $stats['simt_terdaftar'] }}
                            </a>
                            <a href="{{ route('admin.simt.export') }}" class="px-3 py-1.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 font-semibold text-emerald-800">
                                Ekspor Rekap SIMT (.xlsx)
                            </a>
                        </div>
                    @endhasanyrole
                </div>
            @endhasanyrole

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Total Pengajuan Saya</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $siswaStats['total'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Dalam Proses Verifikasi</p>
                    <p class="text-3xl font-extrabold text-sky-700 mt-1">{{ $siswaStats['proses'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Terkurasi / Perlu Revisi</p>
                    <p class="text-3xl font-extrabold text-emerald-700 mt-1">
                        {{ $siswaStats['terkurasi'] }}
                        <span class="text-base text-rose-600 font-semibold">/ {{ $siswaStats['revisi'] }}</span>
                    </p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Perolehan Medali Terkurasi</p>
                    <div class="mt-2 flex items-center gap-2 text-xs font-bold">
                        <span class="px-2 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200">Emas: {{ $siswaStats['emas'] }}</span>
                        <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-300">Perak: {{ $siswaStats['perak'] }}</span>
                        <span class="px-2 py-1 rounded-lg bg-orange-50 text-orange-700 border border-orange-200">Perunggu: {{ $siswaStats['perunggu'] }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Riwayat Pengajuan Terbaru</h3>
                    <a href="{{ route('siswa.prestasi.index') }}" class="text-sm text-indigo-700 font-semibold hover:underline">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Kode Tiket</th>
                                <th class="px-6 py-3">Lomba / Cabang</th>
                                <th class="px-6 py-3">Capaian</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($riwayatTerbaru as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-mono text-xs font-semibold text-slate-700">{{ $item->kode_tiket }}</td>
                                    <td class="px-6 py-3">
                                        <p class="font-semibold text-slate-900">{{ $item->cabang_lomba }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->ajang->nama_ajang }} ({{ $item->tingkat_label }})</p>
                                    </td>
                                    <td class="px-6 py-3 font-medium">{{ $item->capaian }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full border {{ $item->status_badge_class }}">
                                            {{ $item->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('siswa.prestasi.show', $item) }}" class="text-indigo-700 font-semibold hover:underline text-xs">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                        Belum ada pengajuan prestasi. Klik <strong>+ Ajukan Prestasi</strong> untuk mulai mengunggah sertifikat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
