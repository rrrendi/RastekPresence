<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturans';

    protected $fillable = [
        'nama_perusahaan',
        'alamat_perusahaan',
        'latitude_kantor',
        'longitude_kantor',
        'radius_presensi',
        'jam_masuk',
        'jam_keluar',
        'toleransi_keterlambatan',
    ];

    protected $casts = [
        'latitude_kantor' => 'float',
        'longitude_kantor' => 'float',
        'radius_presensi' => 'integer',
        'toleransi_keterlambatan' => 'integer',
    ];

    // Singleton pattern - hanya ada 1 pengaturan
    public static function getSettings()
    {
        return self::first() ?? self::create([
            'nama_perusahaan' => 'PT Rastek Inovasi Digital',
            'radius_presensi' => 100,
            'jam_masuk' => '08:00:00',
            'jam_keluar' => '17:00:00',
            'toleransi_keterlambatan' => 15,
        ]);
    }
}