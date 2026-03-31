<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PresensiController extends Controller
{
    // Halaman utama presensi
    public function index()
    {
        $user = Auth::user();
        $pengaturan = Pengaturan::getSettings();
        
        // Ambil presensi hari ini
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();
        
        // Ambil log aktivitas hari ini
        $logHariIni = LogAktivitas::where('user_id', $user->id)
            ->whereDate('waktu_aktivitas', today())
            ->orderBy('waktu_aktivitas', 'desc')
            ->get();
        
        // Ambil riwayat presensi 7 hari terakhir
        $riwayatPresensi = Presensi::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->take(7)
            ->get();
        
        return view('presensi.index', compact(
            'presensiHariIni',
            'logHariIni',
            'riwayatPresensi',
            'pengaturan'
        ));
    }
    
    // Proses presensi masuk
    public function masuk(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $user = Auth::user();
        $pengaturan = Pengaturan::getSettings();
        
        // PERBAIKAN: Cek apakah pegawai sedang cuti/izin seharian ini yang SUDAH DISETUJUI
        $izinHariIni = Izin::where('user_id', $user->id)
            ->whereDate('waktu_izin', today())
            ->where('status_izin', 'disetujui')
            ->where('tipe_izin', 'sebelum_masuk')
            ->first();

        if ($izinHariIni) {
            return back()->with('error', 'Anda tidak bisa melakukan presensi masuk. Status Anda hari ini adalah Izin: ' . ucfirst($izinHariIni->jenis_izin));
        }

        // Cek apakah sudah presensi hari ini
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();
        
        if ($presensiHariIni && $presensiHariIni->waktu_masuk) {
            return back()->with('error', 'Anda sudah melakukan presensi masuk hari ini!');
        }
        
        // Validasi lokasi
        $jarak = $this->hitungJarak(
            $request->latitude,
            $request->longitude,
            $pengaturan->latitude_kantor,
            $pengaturan->longitude_kantor
        );
        
        if ($jarak > $pengaturan->radius_presensi) {
            return back()->with('error', 'Anda berada di luar radius presensi! Jarak Anda: ' . round($jarak) . ' meter');
        }
        
        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = 'masuk_' . $user->id . '_' . time() . '.' . $foto->getClientOriginalExtension();
            $fotoPath = $foto->storeAs('presensi', $fotoName, 'public');
        }
        
        // Tentukan status (hadir atau terlambat)
        $waktuMasuk = now();
        $jamMasuk = Carbon::parse($pengaturan->jam_masuk);
        $toleransi = $pengaturan->toleransi_keterlambatan;
        $batasMasuk = $jamMasuk->addMinutes($toleransi);
        
        $status = $waktuMasuk->greaterThan($batasMasuk) ? 'terlambat' : 'hadir';
        
        // Buat atau update presensi
        if ($presensiHariIni) {
            $presensiHariIni->update([
                'waktu_masuk' => $waktuMasuk,
                'latitude_masuk' => $request->latitude,
                'longitude_masuk' => $request->longitude,
                'foto_masuk' => $fotoPath,
                'status' => $status,
            ]);
            $presensi = $presensiHariIni;
        } else {
            $presensi = Presensi::create([
                'user_id' => $user->id,
                'tanggal' => today(),
                'waktu_masuk' => $waktuMasuk,
                'latitude_masuk' => $request->latitude,
                'longitude_masuk' => $request->longitude,
                'foto_masuk' => $fotoPath,
                'status' => $status,
            ]);
        }
        
        // Catat log aktivitas
        LogAktivitas::create([
            'user_id' => $user->id,
            'presensi_id' => $presensi->id,
            'jenis_aktivitas' => 'masuk',
            'waktu_aktivitas' => $waktuMasuk,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'keterangan' => $status === 'terlambat' ? 'Terlambat ' . $waktuMasuk->diffInMinutes($jamMasuk) . ' menit' : 'Tepat waktu',
        ]);
        
        $message = $status === 'terlambat' 
            ? 'Presensi masuk berhasil! Anda terlambat ' . $waktuMasuk->diffInMinutes($jamMasuk) . ' menit.'
            : 'Presensi masuk berhasil! Selamat bekerja.';
        
        return back()->with('success', $message);
    }
    
    // Proses presensi keluar
    public function keluar(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $user = Auth::user();
        $pengaturan = Pengaturan::getSettings();
        
        // Cek apakah sudah presensi masuk hari ini
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();
        
        if (!$presensiHariIni || !$presensiHariIni->waktu_masuk) {
            return back()->with('error', 'Anda belum melakukan presensi masuk hari ini!');
        }
        
        if ($presensiHariIni->waktu_keluar) {
            return back()->with('error', 'Anda sudah melakukan presensi keluar hari ini!');
        }
        
        // Validasi lokasi
        $jarak = $this->hitungJarak(
            $request->latitude,
            $request->longitude,
            $pengaturan->latitude_kantor,
            $pengaturan->longitude_kantor
        );
        
        if ($jarak > $pengaturan->radius_presensi) {
            return back()->with('error', 'Anda berada di luar radius presensi! Jarak Anda: ' . round($jarak) . ' meter');
        }
        
        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = 'keluar_' . $user->id . '_' . time() . '.' . $foto->getClientOriginalExtension();
            $fotoPath = $foto->storeAs('presensi', $fotoName, 'public');
        }
        
        $waktuKeluar = now();
        
        // Update presensi
        $presensiHariIni->update([
            'waktu_keluar' => $waktuKeluar,
            'latitude_keluar' => $request->latitude,
            'longitude_keluar' => $request->longitude,
            'foto_keluar' => $fotoPath,
        ]);
        
        // Catat log aktivitas
        LogAktivitas::create([
            'user_id' => $user->id,
            'presensi_id' => $presensiHariIni->id,
            'jenis_aktivitas' => 'keluar',
            'waktu_aktivitas' => $waktuKeluar,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'keterangan' => 'Pulang kerja',
        ]);
        
        return back()->with('success', 'Presensi keluar berhasil! Terima kasih atas kerja keras Anda hari ini.');
    }
    
    // Proses izin keluar sebentar (saat kerja)
    public function izinKeluarSebentar(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'keterangan' => 'required|string|max:500',
        ]);
        
        $user = Auth::user();
        
        // Cek apakah sudah presensi masuk hari ini
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();
        
        if (!$presensiHariIni || !$presensiHariIni->waktu_masuk) {
            return back()->with('error', 'Anda belum melakukan presensi masuk hari ini!');
        }
        
        if ($presensiHariIni->waktu_keluar) {
            return back()->with('error', 'Anda sudah melakukan presensi keluar hari ini!');
        }
        
        $waktuIzinKeluar = now();
        
        // Catat log aktivitas
        LogAktivitas::create([
            'user_id' => $user->id,
            'presensi_id' => $presensiHariIni->id,
            'jenis_aktivitas' => 'izin_keluar',
            'waktu_aktivitas' => $waktuIzinKeluar,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'keterangan' => $request->keterangan,
        ]);
        
        return back()->with('success', 'Izin keluar sebentar berhasil dicatat. Jangan lupa kembali masuk!');
    }
    
    // Proses kembali masuk (setelah izin keluar sebentar)
    public function kembaliMasuk(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        
        $user = Auth::user();
        $pengaturan = Pengaturan::getSettings();
        
        // Cek apakah sudah presensi masuk hari ini
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();
        
        if (!$presensiHariIni || !$presensiHariIni->waktu_masuk) {
            return back()->with('error', 'Anda belum melakukan presensi masuk hari ini!');
        }
        
        if ($presensiHariIni->waktu_keluar) {
            return back()->with('error', 'Anda sudah melakukan presensi keluar hari ini!');
        }
        
        // Validasi lokasi
        $jarak = $this->hitungJarak(
            $request->latitude,
            $request->longitude,
            $pengaturan->latitude_kantor,
            $pengaturan->longitude_kantor
        );
        
        if ($jarak > $pengaturan->radius_presensi) {
            return back()->with('error', 'Anda berada di luar radius presensi! Jarak Anda: ' . round($jarak) . ' meter');
        }
        
        $waktuKembaliMasuk = now();
        
        // Catat log aktivitas
        LogAktivitas::create([
            'user_id' => $user->id,
            'presensi_id' => $presensiHariIni->id,
            'jenis_aktivitas' => 'kembali_masuk',
            'waktu_aktivitas' => $waktuKembaliMasuk,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'keterangan' => 'Kembali ke kantor',
        ]);
        
        return back()->with('success', 'Kembali masuk berhasil dicatat. Selamat bekerja kembali!');
    }
    
    // Helper: Hitung jarak antara 2 koordinat (Haversine Formula)
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // dalam meter
        
        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);
        
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;
        
        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        
        return $angle * $earthRadius;
    }
}