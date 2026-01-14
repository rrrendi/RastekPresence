<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengakses pengaturan.');
        }
        
        $pengaturan = Pengaturan::getSettings();
        
        return view('pengaturan.index', compact('pengaturan'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengubah pengaturan.');
        }
        
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'nullable|string|max:500',
            'latitude_kantor' => 'required|numeric',
            'longitude_kantor' => 'required|numeric',
            'radius_presensi' => 'required|integer|min:10|max:1000',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'toleransi_keterlambatan' => 'required|integer|min:0|max:60',
        ]);
        
        $pengaturan = Pengaturan::getSettings();
        
        $pengaturan->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat_perusahaan' => $request->alamat_perusahaan,
            'latitude_kantor' => $request->latitude_kantor,
            'longitude_kantor' => $request->longitude_kantor,
            'radius_presensi' => $request->radius_presensi,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'toleransi_keterlambatan' => $request->toleransi_keterlambatan,
        ]);
        
        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}