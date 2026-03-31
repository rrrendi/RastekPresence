<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class IzinController extends Controller
{
    // Halaman daftar izin
    public function index()
    {
        $user = Auth::user();
        
        if ($user->peran === 'admin') {
            // Admin melihat semua izin
            $izins = Izin::with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            // Pegawai hanya melihat izinnya sendiri
            $izins = Izin::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }
        
        return view('izin.index', compact('izins'));
    }
    
    // Halaman form pengajuan izin
    public function create()
    {
        // PERBAIKAN: Cek jika admin, tolak aksesnya
        if (Auth::user()->peran === 'admin') {
            abort(403, 'Admin tidak perlu mengajukan izin.');
        }

        return view('izin.create');
    }
    
    // Proses pengajuan izin
    public function store(Request $request)
    {
        // PERBAIKAN: Pastikan admin tidak bisa memproses fungsi ini via Postman/API
        if (Auth::user()->peran === 'admin') {
            abort(403, 'Admin tidak perlu mengajukan izin.');
        }

        $request->validate([
            'jenis_izin' => 'required|in:sakit,kuliah,keperluan_lain',
            'keterangan' => 'required|string|max:1000',
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'waktu_izin' => 'required|date',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'tipe_izin' => 'required|in:sebelum_masuk,saat_kerja',
        ]);
        
        $user = Auth::user();
        
        // Upload foto bukti
        $fotoBuktiPath = null;
        if ($request->hasFile('foto_bukti')) {
            $foto = $request->file('foto_bukti');
            $fotoName = 'izin_' . $user->id . '_' . time() . '.' . $foto->getClientOriginalExtension();
            $fotoBuktiPath = $foto->storeAs('izin', $fotoName, 'public');
        }
        
        $waktuIzin = Carbon::parse($request->waktu_izin);
        
        $presensiId = null;
        if ($request->tipe_izin === 'saat_kerja') {
            $presensi = Presensi::where('user_id', $user->id)
                ->whereDate('tanggal', $waktuIzin->toDateString())
                ->first();
            
            if (!$presensi) {
                return back()->with('error', 'Anda belum melakukan presensi masuk hari ini!');
            }
            
            $presensiId = $presensi->id;
        } else {
            // PERBAIKAN: Gunakan firstOrCreate agar jika dia pernah buat lalu buat lagi, tidak terjadi double data di database.
            $presensi = Presensi::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'tanggal' => $waktuIzin->toDateString()
                ],
                [
                    'status' => 'izin'
                ]
            );
            
            $presensiId = $presensi->id;
        }
        
        // Buat izin
        Izin::create([
            'user_id' => $user->id,
            'presensi_id' => $presensiId,
            'jenis_izin' => $request->jenis_izin,
            'keterangan' => $request->keterangan,
            'foto_bukti' => $fotoBuktiPath,
            'waktu_izin' => $waktuIzin,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status_izin' => 'menunggu',
            'tipe_izin' => $request->tipe_izin,
        ]);
        
        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil! Menunggu persetujuan admin.');
    }
    
    // Halaman detail izin
    public function show(Izin $izin)
    {
        $user = Auth::user();
        
        // Cek akses
        if ($user->peran !== 'admin' && $izin->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        return view('izin.show', compact('izin'));
    }
    
    // Setujui izin (admin)
    public function setujui(Izin $izin)
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat menyetujui izin.');
        }
        
        $izin->update([
            'status_izin' => 'disetujui',
        ]);
        
        // PERBAIKAN: Hanya ubah status jadi izin jika izinnya "sebelum_masuk" (seharian).
        // Jika izin "saat_kerja" (setengah hari), biarkan statusnya tetap Hadir/Terlambat, jangan dirusak.
        if ($izin->presensi && $izin->tipe_izin === 'sebelum_masuk') {
            $izin->presensi->update([
                'status' => 'izin',
            ]);
        }
        
        return back()->with('success', 'Izin berhasil disetujui.');
    }
    
    // Tolak izin (admin)
    public function tolak(Request $request, Izin $izin)
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat menolak izin.');
        }
        
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);
        
        $izin->update([
            'status_izin' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);
        
        return back()->with('success', 'Izin berhasil ditolak.');
    }
}