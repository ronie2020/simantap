<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_ajang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ajang');
            $table->string('penyelenggara');
            $table->string('bidang'); // Sains, Seni, Olahraga, Lainnya
            $table->string('tingkat'); // Sekolah, Kecamatan, Kabupaten, Provinsi, Nasional, Internasional
            $table->boolean('is_verified')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_ajang');
    }
};
