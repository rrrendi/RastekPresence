<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('presensi_id')->nullable()->constrained('presensis')->onDelete('cascade');
            $table->enum('jenis_aktivitas', ['masuk', 'keluar', 'izin_keluar', 'kembali_masuk']);
            $table->dateTime('waktu_aktivitas');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Index untuk query cepat
            $table->index(['user_id', 'waktu_aktivitas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};