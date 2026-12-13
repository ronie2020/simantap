<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sinkron_simt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained('pengajuan_prestasi')->cascadeOnDelete();
            $table->string('nomor_registrasi_kr')->nullable();
            $table->string('status_nasional')->default('belum_sinkron')->index();
            // belum_sinkron, proses, terdaftar, ditolak
            $table->timestamp('tanggal_sinkron')->nullable();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinkron_simt');
    }
};
