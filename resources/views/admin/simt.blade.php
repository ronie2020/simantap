<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-slate-900">Antrean Sinkronisasi SIMT Nasional</h2>
                <p class="text-xs text-slate-500">Pelaporan prestasi terkurasi ke simt.kemendikdasmen.go.id</p>
            </div>
            <div class="flex items-center gap-2">
                <form method="GET">
                    <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm">
                        <option value="">Semua Status</option>
                        <option value="belum_sinkron" @selected($filter === 'belum_sinkron')>Belum Sinkron</option>
                        <option value="proses" @selected($filter === 'proses')>Proses</option>
                        <option value="terdaftar" @selected($filter === 'terdaftar')>Terdaftar</option>
                        <option value="ditolak" @selected($filter === 'ditolak')>Ditolak</option>
                    </select>
                </form>
                <a href="{{ route('admin.simt.export') }}" class="px-4 py-2 rounded-lg bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800">
                    Ekspor Excel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Tiket & Siswa</th>
                                <th class="px-5 py-3">Prestasi</th>
                                <th class="px-5 py-3">Pembaruan Status & No. KR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($daftar as $item)
                                <tr>
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-mono text-xs font-semibold text-slate-700">{{ $item->kode_tiket }}</p>
                                        <p class="font-semibold text-slate-900 mt-0.5">{{ $item->user->nama_lengkap }}</p>
                                        <p class="text-xs text-slate-500">NISN: {{ $item->user->nomor_induk }} • {{ $item->user->kelas ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-medium text-slate-900">{{ $item->cabang_lomba }} — {{ $item->capaian }}</p>
                                        <p class="text-xs text-slate-500">
                                            {{ $item->ajang->nama_ajang }} ({{ $item->tingkat_prestasi ?: $item->ajang->tingkat }})
                                            • {{ $item->rumpun_talenta ?: $item->ajang->bidang }}
                                        </p>
                                        <p class="text-[11px] text-indigo-700 font-semibold mt-0.5">
                                            {{ $item->kategori_kurasi ?? 'Terkurasi Sekolah' }} • {{ $item->jenis_ajang ?? 'Ajang Kompetisi' }} • {{ $item->pembagian_lomba ?? 'Murid / Peserta Didik / Siswa' }}
                                        </p>
                                        @if ($item->kepesertaan === 'Beregu/Tim' && $item->ketua_tim)
                                            <p class="text-[11px] text-slate-500 mt-0.5">
                                                Tim: Ketua {{ $item->ketua_tim }}@if (! empty($item->anggota_tim)), Anggota: {{ implode(', ', $item->anggota_tim) }}@endif
                                            </p>
                                        @endif
                                        @if ($item->sinkronSimt?->tanggal_sinkron)
                                            <p class="text-[11px] text-emerald-700 mt-1">Sinkron: {{ $item->sinkronSimt->tanggal_sinkron->format('d/m/Y H:i') }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <form method="POST" action="{{ route('admin.simt.update', $item) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            <input type="text" name="nomor_registrasi_kr" value="{{ $item->sinkronSimt?->nomor_registrasi_kr }}" placeholder="KR-XXXX"
                                                class="w-36 rounded-lg border-slate-300 text-xs font-mono">
                                            <select name="status_nasional" class="rounded-lg border-slate-300 text-xs">
                                                @foreach (['belum_sinkron' => 'Belum Sinkron', 'proses' => 'Proses', 'terdaftar' => 'Terdaftar', 'ditolak' => 'Ditolak'] as $val => $lbl)
                                                    <option value="{{ $val }}" @selected(($item->sinkronSimt?->status_nasional ?? 'belum_sinkron') === $val)>{{ $lbl }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-700 text-white text-xs font-semibold hover:bg-indigo-800">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-10 text-center text-slate-400">Belum ada prestasi terkurasi untuk disinkronkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $daftar->links() }}</div>
        </div>
    </div>
</x-app-layout>
