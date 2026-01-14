<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    use HasFactory;

    protected $table = 'izins';

    protected $fillable = [
        'user_id',
        'presensi_id',
        'jenis_izin',
        'keterangan',
        'foto_bukti',
        'waktu_izin',
        'waktu_selesai_izin',
        'latitude',
        'longitude',
        'status_izin',
        'alasan_penolakan',
        'tipe_izin',
    ];

    protected $casts = [
        'waktu_izin' => 'datetime',
        'waktu_selesai_izin' => 'datetime',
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

    // Format jenis izin untuk ditampilkan
    public function getJenisIzinLabel()
    {
        $labels = [
            'sakit' => 'Sakit',
            'kuliah' => 'Kuliah',
            'keperluan_lain' => 'Keperluan Lain',
        ];
        
        return $labels[$this->jenis_izin] ?? $this->jenis_izin;
    }

    // Format status izin untuk ditampilkan
    public function getStatusIzinLabel()
    {
        $labels = [
            'menunggu' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];
        
        return $labels[$this->status_izin] ?? $this->status_izin;
    }

    // Format tipe izin untuk ditampilkan
    public function getTipeIzinLabel()
    {
        $labels = [
            'sebelum_masuk' => 'Sebelum Masuk',
            'saat_kerja' => 'Saat Kerja',
        ];
        
        return $labels[$this->tipe_izin] ?? $this->tipe_izin;
    }
}