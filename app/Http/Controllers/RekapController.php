<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapPresensiExport;

class RekapController extends Controller
{
    // Halaman rekap presensi
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Filter tanggal
        $tanggalMulai = $request->input('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        
        // Filter user (hanya untuk admin)
        $userId = $request->input('user_id');
        
        // Query presensi
        $query = Presensi::with(['user', 'logAktivitas'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
        
        if ($user->peran === 'admin') {
            // Admin bisa filter berdasarkan user
            if ($userId) {
                $query->where('user_id', $userId);
            }
        } else {
            // Pegawai hanya melihat rekapnya sendiri
            $query->where('user_id', $user->id);
        }
        
        $presensis = $query->orderBy('tanggal', 'desc')->paginate(20);
        
        // Daftar user untuk filter (admin)
        $users = $user->peran === 'admin' ? User::where('peran', 'pegawai')->get() : collect();
        
        // Statistik
        $totalHadir = Presensi::where('user_id', $user->peran === 'admin' && $userId ? $userId : $user->id)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();
        
        $totalTerlambat = Presensi::where('user_id', $user->peran === 'admin' && $userId ? $userId : $user->id)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->where('status', 'terlambat')
            ->count();
        
        $totalIzin = Presensi::where('user_id', $user->peran === 'admin' && $userId ? $userId : $user->id)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->where('status', 'izin')
            ->count();
        
        $totalAlpa = Presensi::where('user_id', $user->peran === 'admin' && $userId ? $userId : $user->id)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->where('status', 'alpa')
            ->count();
        
        return view('rekap.index', compact(
            'presensis',
            'users',
            'tanggalMulai',
            'tanggalSelesai',
            'userId',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'totalAlpa'
        ));
    }
    
    // Detail rekap per hari - UPDATED dengan parameter from
    public function detail($id, Request $request)
    {
        $user = Auth::user();
        $presensi = Presensi::with(['user', 'logAktivitas', 'izins'])->findOrFail($id);
        
        // Cek akses
        if ($user->peran !== 'admin' && $presensi->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        // Ambil parameter 'from' untuk menentukan redirect back
        $from = $request->query('from', 'rekap'); // default ke 'rekap'
        
        return view('rekap.detail', compact('presensi', 'from'));
    }
    
    // Export ke Excel
    public function export(Request $request)
    {
        $user = Auth::user();
        
        $tanggalMulai = $request->input('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        $userId = $request->input('user_id');
        
        // Query presensi
        $query = Presensi::with(['user', 'logAktivitas'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
        
        if ($user->peran === 'admin') {
            if ($userId) {
                $query->where('user_id', $userId);
            }
        } else {
            $query->where('user_id', $user->id);
        }
        
        $presensis = $query->orderBy('tanggal', 'desc')->get();
        
        return Excel::download(
            new RekapPresensiExport($presensis), 
            'rekap_presensi_' . $tanggalMulai . '_' . $tanggalSelesai . '.xlsx'
        );
    }
}