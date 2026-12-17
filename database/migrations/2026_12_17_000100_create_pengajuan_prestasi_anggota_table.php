<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_prestasi_anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan_prestasi')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('peran')->default('anggota');
            $table->timestamps();

            $table->unique(['pengajuan_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_prestasi_anggota');
    }
};
