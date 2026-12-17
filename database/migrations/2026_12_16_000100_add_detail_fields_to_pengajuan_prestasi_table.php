<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_prestasi', function (Blueprint $table) {
            $table->string('ketua_tim')->nullable()->after('kepesertaan');
            $table->json('anggota_tim')->nullable()->after('ketua_tim');
            $table->string('rumpun_talenta')->nullable()->after('cabang_lomba');
            $table->string('kategori_kurasi')->nullable()->default('Terkurasi Sekolah')->after('rumpun_talenta');
            $table->string('jenis_ajang')->nullable()->default('Ajang Kompetisi')->after('kategori_kurasi');
            $table->string('tingkat_prestasi')->nullable()->after('jenis_ajang');
            $table->string('pembagian_lomba')->nullable()->default('Murid / Peserta Didik / Siswa')->after('tingkat_prestasi');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_prestasi', function (Blueprint $table) {
            $table->dropColumn([
                'ketua_tim',
                'anggota_tim',
                'rumpun_talenta',
                'kategori_kurasi',
                'jenis_ajang',
                'tingkat_prestasi',
                'pembagian_lomba',
            ]);
        });
    }
};
