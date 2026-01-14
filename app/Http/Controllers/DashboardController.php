<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\Izin;
use App\Models\User;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pengaturan = Pengaturan::getSettings();
        
        // Gunakan pengecekan langsung
        if ($user->peran === 'admin') {
            return $this->dashboardAdmin();
        } else {
            return $this->dashboardPegawai();
        }
    }
    
    private function dashboardAdmin()
    {
        // Statistik hari ini
        $hariIni = today();
        
        $totalPegawai = User::where('peran', 'pegawai')->where('status', 'aktif')->count();
        
        $sudahPresensi = Presensi::whereDate('tanggal', $hariIni)
            ->whereNotNull('waktu_masuk')
            ->count();
        
        $belumPresensi = $totalPegawai - $sudahPresensi;
        
        $terlambat = Presensi::whereDate('tanggal', $hariIni)
            ->where('status', 'terlambat')
            ->count();
        
        $izinMenunggu = Izin::where('status_izin', 'menunggu')->count();
        
        // Presensi hari ini
        $presensiHariIni = Presensi::with('user')
            ->whereDate('tanggal', $hariIni)
            ->orderBy('waktu_masuk', 'desc')
            ->take(10)
            ->get();
        
        // Izin menunggu persetujuan
        $izinMenungguList = Izin::with('user')
            ->where('status_izin', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Chart presensi 7 hari terakhir
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i);
            $hadir = Presensi::whereDate('tanggal', $tanggal)
                ->whereIn('status', ['hadir', 'terlambat'])
                ->count();
            
            $chartData[] = [
                'tanggal' => $tanggal->format('d M'),
                'hadir' => $hadir,
            ];
        }
        
        return view('dashboard.admin', compact(
            'totalPegawai',
            'sudahPresensi',
            'belumPresensi',
            'terlambat',
            'izinMenunggu',
            'presensiHariIni',
            'izinMenungguList',
            'chartData'
        ));
    }
    
    private function dashboardPegawai()
    {
        $user = Auth::user();
        $pengaturan = Pengaturan::getSettings();
        
        // Presensi hari ini - gunakan query langsung
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();
        
        // Statistik bulan ini
        $bulanIni = now()->startOfMonth();
        $akhirBulan = now()->endOfMonth();
        
        $totalHadir = Presensi::where('user_id', $user->id)
            ->whereBetween('tanggal', [$bulanIni, $akhirBulan])
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();
        
        $totalTerlambat = Presensi::where('user_id', $user->id)
            ->whereBetween('tanggal', [$bulanIni, $akhirBulan])
            ->where('status', 'terlambat')
            ->count();
        
        $totalIzin = Presensi::where('user_id', $user->id)
            ->whereBetween('tanggal', [$bulanIni, $akhirBulan])
            ->where('status', 'izin')
            ->count();
        
        // Riwayat presensi 7 hari terakhir
        $riwayatPresensi = Presensi::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->take(7)
            ->get();
        
        // Izin terbaru
        $izinTerbaru = Izin::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard.pegawai', compact(
            'presensiHariIni',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'riwayatPresensi',
            'izinTerbaru',
            'pengaturan'
        ));
    }
}