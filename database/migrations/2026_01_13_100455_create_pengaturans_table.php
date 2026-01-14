<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan')->default('PT Rastek Inovasi Digital');
            $table->string('alamat_perusahaan')->nullable();
            $table->decimal('latitude_kantor', 10, 8)->nullable(); // -90.00000000 to 90.00000000
            $table->decimal('longitude_kantor', 11, 8)->nullable(); // -180.00000000 to 180.00000000
            $table->integer('radius_presensi')->default(100); // dalam meter
            $table->time('jam_masuk')->default('08:00:00');
            $table->time('jam_keluar')->default('17:00:00');
            $table->integer('toleransi_keterlambatan')->default(15); // dalam menit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};