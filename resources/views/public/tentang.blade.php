@extends('layouts.public')

@section('title', 'Tentang SIMANTAP — SMPN 3 Lakbok')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="max-w-3xl mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#1565C0]">Arsitektur &amp; Pedoman Kurasi</span>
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
                    <p class="text-xs text-slate-600 leading-relaxed">Sinkronisasi NISN Dapodik &amp; asesmen minat bakat siswa kelas VII–IX untuk pembinaan ekskul/OSN.</p>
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
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">Portofolio &amp; CV QR</h3>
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
            <!-- 5 Rumpun Talenta -->
            <div class="lg:col-span-6 space-y-4">
                <h2 class="font-display font-bold text-xl text-slate-900 mb-2">5 Rumpun Talenta SIMANTAP</h2>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-atom"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Sains, Riset, dan Inovasi</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">OSN (Matematika, IPA, IPS), OPSI/KIR, Robotika, Literasi &amp; Numerasi, serta Teknologi Informasi.</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-person-running"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Olahraga dan Ketangkasan</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">O2SN (Atletik, Pencak Silat, Karate, Bulu Tangkis, Renang), GSI, Bola Voli, serta Pramuka/LKBB.</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Seni Budaya</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">FLS2N (Tari Kreasi, Musik Tradisional, Menyanyi Solo, Desain Poster, Pantomim, Kriya).</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Bahasa dan Sastra</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Debat, Pidato, Story Telling, Baca Puisi, Menulis Cerpen/Artikel, dan Festival Tunas Bahasa Ibu.</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-mosque"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Keagamaan</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">MTQ, MHQ, Pentas PAI, Kaligrafi, Da'i Muda, dan kompetisi keagamaan lainnya.</p>
                    </div>
                </div>
            </div>

            <!-- Pedoman Standar Puspresnas -->
            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                <div>
                    <h2 class="font-display font-bold text-xl text-slate-900 mb-1">Pedoman Standar Kurasi Puspresnas</h2>
                    <p class="text-xs text-slate-500">Klasemen dan pencatatan mengacu pada perolehan medali/capaian serta status kurasi SIMT Puspresnas.</p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Tingkatan Prestasi</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tingkatList as $t)
                            <span class="px-3 py-1.5 rounded-xl bg-blue-50 text-[#0B3B8C] border border-blue-200 text-xs font-bold">{{ $t }}</span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Kategori Capaian / Medali</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($capaianList as $c)
                            <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">{{ $c }}</span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Status Kurasi Data</h3>
                    <ul class="space-y-2 text-xs text-slate-700">
                        @foreach ($kategoriKurasiList as $k)
                            <li class="p-3 rounded-xl bg-slate-50 border border-slate-200 font-semibold">
                                <i class="fa-solid fa-certificate text-emerald-600 mr-1.5"></i>{{ $k }}
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-[11px] text-slate-500 mt-2">
                        Catatan: Pengajuan berstatus <strong>Terkurasi Sekolah</strong> akan otomatis ditingkatkan menjadi <strong>Terkurasi Puspresnas</strong> setelah terdaftar pada portal SIMT.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Pembagian Lomba</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($pembagianLombaList as $p)
                            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold">{{ $p }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
