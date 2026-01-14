<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('presensi_id')->nullable()->constrained('presensis')->onDelete('cascade');
            $table->enum('jenis_izin', ['sakit', 'kuliah', 'keperluan_lain']);
            $table->text('keterangan');
            $table->string('foto_bukti')->nullable();
            $table->dateTime('waktu_izin');
            $table->dateTime('waktu_selesai_izin')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('status_izin', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->enum('tipe_izin', ['sebelum_masuk', 'saat_kerja'])->default('sebelum_masuk');
            $table->timestamps();
            
            // Index untuk query cepat
            $table->index(['user_id', 'waktu_izin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izins');
    }
};