<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Presensi;
use App\Models\LogAktivitas;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// JADWAL OTOMATIS: Berjalan setiap hari jam 23:59 malam
Schedule::call(function () {
    // Cari semua absen hari ini yang belum melakukan "Absen Keluar"
    $presensiGantung = Presensi::whereDate('tanggal', today())
        ->whereNotNull('waktu_masuk')
        ->whereNull('waktu_keluar')
        ->get();

    foreach ($presensiGantung as $presensi) {
        // Paksakan waktu keluar pada akhir hari (23:59:00)
        $waktuKeluarSistem = Carbon::parse($presensi->tanggal->format('Y-m-d') . ' 23:59:00');
        
        // Update tabel presensi
        $presensi->update([
            'waktu_keluar' => $waktuKeluarSistem,
        ]);

        // Catat di log aktivitas bahwa sistem yang menutupnya
        LogAktivitas::create([
            'user_id' => $presensi->user_id,
            'presensi_id' => $presensi->id,
            'jenis_aktivitas' => 'keluar',
            'waktu_aktivitas' => $waktuKeluarSistem,
            'keterangan' => 'Sistem: Auto-Checkout (Pegawai lupa absen pulang)',
            'latitude' => $presensi->latitude_masuk, // Menyalin koordinat masuk karena tidak ada data
            'longitude' => $presensi->longitude_masuk,
        ]);
    }
})->dailyAt('23:59');