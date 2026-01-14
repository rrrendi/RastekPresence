<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'presensi_id',
        'jenis_aktivitas',
        'waktu_aktivitas',
        'latitude',
        'longitude',
        'keterangan',
    ];

    protected $casts = [
        'waktu_aktivitas' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Presensi
    public function presensi()
    {
        return $this->belongsTo(Presensi::class);
    }

    // Format jenis aktivitas untuk ditampilkan
    public function getJenisAktivitasLabel()
    {
        $labels = [
            'masuk' => 'Masuk',
            'keluar' => 'Keluar/Pulang',
            'izin_keluar' => 'Izin Keluar Sebentar',
            'kembali_masuk' => 'Kembali Masuk',
        ];
        
        return $labels[$this->jenis_aktivitas] ?? $this->jenis_aktivitas;
    }

    // Badge color untuk UI
    public function getBadgeColor()
    {
        $colors = [
            'masuk' => 'success',
            'keluar' => 'danger',
            'izin_keluar' => 'warning',
            'kembali_masuk' => 'info',
        ];
        
        return $colors[$this->jenis_aktivitas] ?? 'secondary';
    }
}