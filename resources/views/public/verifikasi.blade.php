@extends('layouts.public')

@section('title', 'Verifikasi Keaslian ' . $prestasi->kode_tiket . ' — SIMANTAP')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="{{ route('public.index') }}" class="text-sm text-indigo-700 hover:underline font-medium">← Kembali ke Pencarian</a>

        <div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @if ($prestasi->status_kurasi === 'terkurasi')
                <div class="bg-emerald-600 text-white px-6 py-5 flex items-center justify-between">
                    <div>
                        <span class="text-xs uppercase tracking-wider font-semibold text-emerald-100">Hasil Pemindaian QR Code</span>
                        <h1 class="text-2xl font-extrabold mt-0.5">SERTIFIKAT ASLI & TERKURASI</h1>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold">✓</div>
                </div>
            @else
                <div class="bg-amber-500 text-white px-6 py-5">
                    <span class="text-xs uppercase tracking-wider font-semibold text-amber-100">Status Dokumen</span>
                    <h1 class="text-2xl font-extrabold mt-0.5">{{ strtoupper($prestasi->status_label) }}</h1>
                    <p class="text-sm text-amber-50 mt-1">Dokumen ini belum selesai dikurasi penuh oleh pihak sekolah.</p>
                </div>
            @endif

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500">Kode Tiket</p>
                        <p class="font-mono font-bold text-slate-900 mt-0.5">{{ $prestasi->kode_tiket }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500">Status Pelaporan SIMT</p>
                        <p class="font-bold text-slate-900 mt-0.5">
                            {{ $prestasi->sinkronSimt?->status_label ?? 'Belum Sinkron' }}
                            @if ($prestasi->sinkronSimt?->nomor_registrasi_kr)
                                <span class="text-emerald-700 font-mono text-xs block">{{ $prestasi->sinkronSimt->nomor_registrasi_kr }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Nama Siswa</dt>
                        <dd class="col-span-2 font-semibold text-slate-900">{{ $prestasi->user->nama_lengkap }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">NISN / Kelas</dt>
                        <dd class="col-span-2 text-slate-800">{{ $prestasi->user->nomor_induk }} @if ($prestasi->user->kelas) / Kelas {{ $prestasi->user->kelas }} @endif</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Pembagian Lomba</dt>
                        <dd class="col-span-2 text-slate-800">{{ $prestasi->pembagian_label }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Ajang Lomba</dt>
                        <dd class="col-span-2 text-slate-800 font-medium">{{ $prestasi->ajang->nama_ajang }} ({{ $prestasi->jenis_ajang ?? 'Ajang Kompetisi' }})</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Penyelenggara</dt>
                        <dd class="col-span-2 text-slate-800">{{ $prestasi->ajang->penyelenggara }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Cabang / Rumpun / Tingkat</dt>
                        <dd class="col-span-2 text-slate-800">{{ $prestasi->cabang_lomba }} — {{ $prestasi->rumpun_label }} ({{ $prestasi->tingkat_label }})</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Capaian / Kepesertaan</dt>
                        <dd class="col-span-2 font-semibold text-indigo-700">{{ $prestasi->capaian }} ({{ $prestasi->kepesertaan }})</dd>
                    </div>
                    @if ($prestasi->kepesertaan === 'Beregu/Tim' && ($prestasi->ketua_tim || ! empty($prestasi->anggota_tim)))
                        <div class="py-3 grid grid-cols-3 gap-2">
                            <dt class="text-slate-500">Anggota Tim</dt>
                            <dd class="col-span-2 text-slate-800">
                                <span class="font-semibold">Ketua: {{ $prestasi->ketua_tim ?? '-' }}</span>
                                @if (! empty($prestasi->anggota_tim))
                                    <span class="block text-xs text-slate-600 mt-0.5">Anggota: {{ implode(', ', $prestasi->anggota_tim) }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Tanggal Sertifikat</dt>
                        <dd class="col-span-2 text-slate-800">{{ $prestasi->tanggal_sertifikat->format('d F Y') }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-2">
                        <dt class="text-slate-500">Status Kurasi</dt>
                        <dd class="col-span-2 font-bold text-indigo-700">{{ $prestasi->kategori_kurasi_label }}</dd>
                    </div>
                </dl>

                @if ($prestasi->logKurasi->isNotEmpty())
                    <div class="pt-4 border-t border-slate-200">
                        <h2 class="text-sm font-bold text-slate-800 mb-3">Riwayat Verifikasi</h2>
                        <ul class="space-y-2 text-xs">
                            @foreach ($prestasi->logKurasi as $log)
                                <li class="flex items-start justify-between bg-slate-50 rounded-lg p-3">
                                    <div>
                                        <span class="font-semibold text-slate-800 uppercase">{{ str_replace('_', ' ', $log->status_aksi) }}</span>
                                        <span class="text-slate-500">oleh {{ $log->kurator->nama_lengkap }}</span>
                                        @if ($log->catatan)
                                            <p class="text-slate-600 mt-0.5">{{ $log->catatan }}</p>
                                        @endif
                                    </div>
                                    <span class="text-slate-400 whitespace-nowrap ms-2">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
