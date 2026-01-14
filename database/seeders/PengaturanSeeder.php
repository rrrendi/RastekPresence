<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::create([
            'nama_perusahaan' => 'PT Rastek Inovasi Digital',
            'alamat_perusahaan' => 'Jl. Raya Bandung No. 123, Bandung, Jawa Barat',
            'latitude_kantor' => -6.9467364, // Contoh koordinat (sesuaikan dengan lokasi kantor Anda)
            'longitude_kantor' => 107.5938228,
            'radius_presensi' => 100, // 100 meter
            'jam_masuk' => '08:00:00',
            'jam_keluar' => '17:00:00',
            'toleransi_keterlambatan' => 15, // 15 menit
        ]);
    }
}