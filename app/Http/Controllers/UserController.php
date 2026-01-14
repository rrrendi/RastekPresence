<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Halaman daftar user
    public function index()
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengakses halaman ini.');
        }
        
        $users = User::where('peran', 'pegawai')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('users.index', compact('users'));
    }
    
    // Halaman form tambah user
    public function create()
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengakses halaman ini.');
        }
        
        return view('users.create');
    }
    
    // Proses tambah user
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if ($user->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat menambah user.');
        }
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'jabatan' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);
        
        // Upload foto profil jika ada
        $fotoProfil = null;
        if ($request->hasFile('foto_profil')) {
            $foto = $request->file('foto_profil');
            $fotoName = 'profil_' . time() . '.' . $foto->getClientOriginalExtension();
            $fotoProfil = $foto->storeAs('profil', $fotoName, 'public');
        }
        
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => 'pegawai',
            'jabatan' => $request->jabatan,
            'divisi' => $request->divisi,
            'nomor_telepon' => $request->nomor_telepon,
            'foto_profil' => $fotoProfil,
            'status' => $request->status,
        ]);
        
        return redirect()->route('users.index')->with('success', 'Akun pegawai berhasil ditambahkan!');
    }
    
    // Halaman form edit user
    public function edit(User $user)
    {
        $currentUser = Auth::user();
        
        if ($currentUser->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengakses halaman ini.');
        }
        
        return view('users.edit', compact('user'));
    }
    
    // Proses update user
    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();
        
        if ($currentUser->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengubah user.');
        }
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'jabatan' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);
        
        // Upload foto profil jika ada
        $fotoProfil = $user->foto_profil;
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama
            if ($fotoProfil) {
                Storage::disk('public')->delete($fotoProfil);
            }
            
            $foto = $request->file('foto_profil');
            $fotoName = 'profil_' . time() . '.' . $foto->getClientOriginalExtension();
            $fotoProfil = $foto->storeAs('profil', $fotoName, 'public');
        }
        
        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'divisi' => $request->divisi,
            'nomor_telepon' => $request->nomor_telepon,
            'foto_profil' => $fotoProfil,
            'status' => $request->status,
        ]);
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }
        
        return redirect()->route('users.index')->with('success', 'Akun pegawai berhasil diperbarui!');
    }
    
    // Hapus user
    public function destroy(User $user)
    {
        $currentUser = Auth::user();
        
        if ($currentUser->peran !== 'admin') {
            abort(403, 'Hanya admin yang dapat menghapus user.');
        }
        
        // Tidak bisa hapus diri sendiri
        if ($user->id === $currentUser->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }
        
        // Hapus foto profil
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }
        
        $user->delete();
        
        return redirect()->route('users.index')->with('success', 'Akun pegawai berhasil dihapus!');
    }
}