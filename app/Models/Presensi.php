<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensis';

    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu_masuk',
        'waktu_keluar',
        'latitude_masuk',
        'longitude_masuk',
        'latitude_keluar',
        'longitude_keluar',
        'foto_masuk',
        'foto_keluar',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
        'latitude_masuk' => 'float',
        'longitude_masuk' => 'float',
        'latitude_keluar' => 'float',
        'longitude_keluar' => 'float',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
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

    // Hitung durasi kerja
    public function getDurasiKerja()
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            $masuk = Carbon::parse($this->waktu_masuk);
            $keluar = Carbon::parse($this->waktu_keluar);
            
            $diff = $masuk->diff($keluar);
            return $diff->format('%H jam %I menit');
        }
        return '-';
    }

    // Cek apakah terlambat
    public function isTerlambat()
    {
        if ($this->waktu_masuk) {
            $pengaturan = Pengaturan::getSettings();
            $jamMasuk = Carbon::parse($pengaturan->jam_masuk);
            $waktuMasuk = Carbon::parse($this->waktu_masuk);
            
            $toleransi = $pengaturan->toleransi_keterlambatan;
            $batasMasuk = $jamMasuk->addMinutes($toleransi);
            
            return $waktuMasuk->greaterThan($batasMasuk);
        }
        return false;
    }

    // PERBAIKAN: Hitung keterlambatan dalam format Jam dan Menit
    public function hitungKeterlambatan()
    {
        if ($this->isTerlambat()) {
            $pengaturan = Pengaturan::getSettings();
            $jamMasuk = Carbon::parse($pengaturan->jam_masuk);
            $waktuMasuk = Carbon::parse($this->waktu_masuk);
            
            // Gunakan abs() untuk menghilangkan minus dan (int) untuk menghilangkan desimal pecahan
            $totalMenit = (int) abs($waktuMasuk->diffInMinutes($jamMasuk));
            
            $jam = floor($totalMenit / 60);
            $menit = $totalMenit % 60;
            
            if ($jam > 0) {
                return "{$jam} jam {$menit} menit";
            }
            
            return "{$menit} menit";
        }
        return "0 menit";
    }
}