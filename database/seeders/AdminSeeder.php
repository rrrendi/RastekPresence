<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@rastek.com',
            'password' => Hash::make('admin123'),
            'peran' => 'admin',
            'jabatan' => 'Administrator',
            'divisi' => 'IT',
            'nomor_telepon' => '08123456789',
            'status' => 'aktif',
        ]);

        // Buat beberapa pegawai dummy
        User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@rastek.com',
            'password' => Hash::make('password'),
            'peran' => 'pegawai',
            'jabatan' => 'Web Developer',
            'divisi' => 'IT',
            'nomor_telepon' => '08123456788',
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti@rastek.com',
            'password' => Hash::make('password'),
            'peran' => 'pegawai',
            'jabatan' => 'UI/UX Designer',
            'divisi' => 'Design',
            'nomor_telepon' => '08123456787',
            'status' => 'aktif',
        ]);
    }
}