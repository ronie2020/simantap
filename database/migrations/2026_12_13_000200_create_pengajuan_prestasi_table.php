<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_prestasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ajang_id')->constrained('master_ajang')->restrictOnDelete();
            $table->string('cabang_lomba');
            $table->string('capaian');
            $table->string('kepesertaan')->default('Individu'); // Individu, Beregu/Tim
            $table->date('tanggal_sertifikat');
            $table->string('file_sertifikat');
            $table->string('file_sk')->nullable();
            $table->string('foto_kegiatan')->nullable();
            $table->unsignedInteger('poin')->default(0);
            $table->string('status_kurasi')->default('menunggu_pembina')->index();
            // menunggu_pembina, menunggu_kurator, terkurasi, perlu_revisi
            $table->text('catatan_revisi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_prestasi');
    }
};
