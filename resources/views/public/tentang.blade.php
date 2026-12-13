@extends('layouts.public')

@section('title', 'Tentang SIMANTAP — SMPN 3 Lakbok')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="max-w-3xl mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#1565C0]">Arsitektur & Pedoman Kurasi</span>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900 mt-1 mb-3">Mengenal SIMANTAP SMPN 3 Lakbok</h1>
            <p class="text-slate-600 leading-relaxed">
                SIMANTAP mengadaptasi kerangka kerja <strong>Sistem Informasi Manajemen Talenta (SIMT) Puspresnas</strong> ke dalam ekosistem satuan pendidikan untuk menjamin setiap potensi dan prestasi peserta didik tercatat secara sahih, terukur, dan berkelanjutan.
            </p>
        </div>

        <!-- 5 Tahapan Alur Kerja -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm mb-10">
            <h2 class="font-display font-bold text-xl text-slate-900 mb-6 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-blue-100 text-[#0B3B8C] flex items-center justify-center text-sm"><i class="fa-solid fa-diagram-project"></i></span>
                5 Tahapan Alur Kerja Sistem (End-to-End Workflow)
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <span class="inline-flex w-7 h-7 rounded-full bg-[#0B3B8C] text-white font-bold text-xs items-center justify-center mb-3">1</span>
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">Pemetaan Talenta</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Sinkronisasi NISN Dapodik & asesmen minat bakat siswa kelas VII–IX untuk pembinaan ekskul/OSN.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <span class="inline-flex w-7 h-7 rounded-full bg-[#0B3B8C] text-white font-bold text-xs items-center justify-center mb-3">2</span>
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">Pengajuan Klaim</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Siswa mengunggah sertifikat, SK pemenang, dan dokumentasi foto untuk memperoleh kode tiket.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <span class="inline-flex w-7 h-7 rounded-full bg-[#0B3B8C] text-white font-bold text-xs items-center justify-center mb-3">3</span>
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">Kurasi Berjenjang</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Verifikasi substansi oleh Guru Pembina dan validasi kredibilitas oleh Wakasek Kesiswaan.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <span class="inline-flex w-7 h-7 rounded-full bg-[#0B3B8C] text-white font-bold text-xs items-center justify-center mb-3">4</span>
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">Portofolio & CV QR</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Publikasi ke halaman utama sekolah dan penerbitan CV Prestasi resmi ber-QR Code.</p>
                </div>
                <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
                    <span class="inline-flex w-7 h-7 rounded-full bg-amber-500 text-slate-900 font-bold text-xs items-center justify-center mb-3">5</span>
                    <h3 class="font-bold text-[#0B3B8C] text-sm mb-1.5">Sinkron SIMT Pusat</h3>
                    <p class="text-xs text-slate-700 leading-relaxed">Operator melaporkan berkas terkurasi ke portal <em>simt.kemendikdasmen.go.id</em> hingga terbit kode KR.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- 3 Rumpun Talenta -->
            <div class="lg:col-span-5 space-y-4">
                <h2 class="font-display font-bold text-xl text-slate-900 mb-2">3 Rumpun Talenta Puspresnas</h2>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-atom"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">Sains, Riset & Inovasi</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">OSN (Matematika, IPA, IPS), Lomba Karya Ilmiah Remaja, Literasi & Numerasi, Robotika, serta Teknologi Informasi.</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">Seni, Bahasa & Budaya</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">FLS2N (Tari Kreasi, Musik Tradisional, Menyanyi Solo, Desain Poster, Pantomim), Baca Puisi, serta MTQ/Pentas PAI.</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-person-running"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">Olahraga & Ketangkasan</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">O2SN (Atletik, Pencak Silat, Karate, Bulu Tangkis, Renang), Gala Siswa Indonesia (GSI), Bola Voli, serta Pramuka/LKBB.</p>
                    </div>
                </div>
            </div>

            <!-- Matriks Bobot Poin -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <h2 class="font-display font-bold text-xl text-slate-900 mb-2">Matriks Penilaian Poin Prestasi</h2>
                <p class="text-xs text-slate-500 mb-5">Standar skor otomatis yang dihitung sistem (`PoinCalculator`) setelah pengajuan lolos kurasi.</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 text-xs uppercase">
                                <th class="py-3 px-4 rounded-tl-xl font-bold">Tingkat Ajang</th>
                                <th class="py-3 px-3 font-bold text-center">Juara 1 / Emas</th>
                                <th class="py-3 px-3 font-bold text-center">Juara 2 / Perak</th>
                                <th class="py-3 px-3 font-bold text-center">Juara 3 / Perunggu</th>
                                <th class="py-3 px-4 rounded-tr-xl font-bold text-center">Finalis</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($tingkatRows as $label => $vals)
                                <tr class="hover:bg-blue-50/40">
                                    <td class="py-3 px-4 font-semibold {{ str_contains($label, 'Nasional') ? 'text-amber-700' : '' }}">
                                        @if (str_contains($label, 'Nasional'))
                                            <i class="fa-solid fa-crown mr-1.5"></i>
                                        @endif
                                        {{ $label }}
                                    </td>
                                    <td class="py-3 px-3 text-center font-extrabold text-[#0B3B8C]">{{ $vals['juara_1'] }}</td>
                                    <td class="py-3 px-3 text-center font-bold">{{ $vals['juara_2'] }}</td>
                                    <td class="py-3 px-3 text-center font-bold">{{ $vals['juara_3'] }}</td>
                                    <td class="py-3 px-4 text-center">{{ $vals['harapan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
