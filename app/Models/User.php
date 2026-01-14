<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
        'jabatan',
        'divisi',
        'nomor_telepon',
        'foto_profil',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke Presensi
    public function presensis()
    {
        return $this->hasMany(Presensi::class);
    }

    // Relasi ke Izin
    public function izins()
    {
        return $this->hasMany(Izin::class);
    }

    // Relasi ke Log Aktivitas
    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class);
    }

    // Helper method untuk cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->peran === 'admin';
    }

    // Helper method untuk cek apakah user adalah pegawai
    public function isPegawai()
    {
        return $this->peran === 'pegawai';
    }

    // Mendapatkan presensi hari ini
    public function presensiHariIni()
    {
        return $this->presensis()
            ->whereDate('tanggal', today())
            ->first();
    }
}