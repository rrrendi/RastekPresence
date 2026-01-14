@extends('layouts.app')

@section('title', 'Dashboard Pegawai')

@section('content')
<div class="container-fluid">
    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient text-black" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body py-4">
                    <h3 class="mb-2">Selamat Datang, {{ Auth::user()->nama }}! 👋</h3>
                    <p class="mb-0">{{ Auth::user()->jabatan }} - {{ Auth::user()->divisi }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Bulan Ini -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Hadir</p>
                            <h3 class="mb-0">{{ $totalHadir }} Hari</h3>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                        <div class="text-success" style="font-size: 2.5rem;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Terlambat</p>
                            <h3 class="mb-0">{{ $totalTerlambat }} Kali</h3>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                        <div class="text-warning" style="font-size: 2.5rem;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card stat-card info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Izin</p>
                            <h3 class="mb-0">{{ $totalIzin }} Kali</h3>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                        <div class="text-info" style="font-size: 2.5rem;">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Status Presensi Hari Ini -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Status Presensi Hari Ini</h5>
                </div>
                <div class="card-body">
                    @if($presensiHariIni)
                        <div class="row text-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-box-arrow-in-right text-success" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2 mb-1">Waktu Masuk</h6>
                                    @if($presensiHariIni->waktu_masuk)
                                        <h4 class="text-success mb-0">{{ $presensiHariIni->waktu_masuk->format('H:i') }}</h4>
                                        @if($presensiHariIni->status === 'terlambat')
                                            <small class="text-warning">
                                                <i class="bi bi-exclamation-triangle"></i>
                                                Terlambat {{ $presensiHariIni->hitungKeterlambatan() }} menit
                                            </small>
                                        @else
                                            <small class="text-success">
                                                <i class="bi bi-check-circle"></i>
                                                Tepat waktu
                                            </small>
                                        @endif
                                    @else
                                        <h4 class="text-muted mb-0">Belum Presensi</h4>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-box-arrow-right text-danger" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2 mb-1">Waktu Keluar</h6>
                                    @if($presensiHariIni->waktu_keluar)
                                        <h4 class="text-danger mb-0">{{ $presensiHariIni->waktu_keluar->format('H:i') }}</h4>
                                        <small class="text-muted">
                                            Durasi: {{ $presensiHariIni->getDurasiKerja() }}
                                        </small>
                                    @else
                                        <h4 class="text-muted mb-0">Belum Presensi</h4>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-calendar-check"></i> Kelola Presensi
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 text-muted">Anda belum melakukan presensi hari ini</h5>
                            <p class="text-muted">Jam kerja: {{ $pengaturan->jam_masuk }} - {{ $pengaturan->jam_keluar }}</p>
                            <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-lg mt-2">
                                <i class="bi bi-calendar-check"></i> Mulai Presensi
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Menu Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('presensi.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-calendar-check"></i> Presensi
                        </a>
                        <a href="{{ route('izin.create') }}" class="btn btn-outline-warning">
                            <i class="bi bi-file-earmark-plus"></i> Ajukan Izin
                        </a>
                        <a href="{{ route('rekap.index') }}" class="btn btn-outline-info">
                            <i class="bi bi-file-earmark-bar-graph"></i> Lihat Rekap
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-person"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Info</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <small class="text-muted">Jam Masuk</small>
                        <div class="fw-bold">{{ $pengaturan->jam_masuk }}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Jam Keluar</small>
                        <div class="fw-bold">{{ $pengaturan->jam_keluar }}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Toleransi Keterlambatan</small>
                        <div class="fw-bold">{{ $pengaturan->toleransi_keterlambatan }} Menit</div>
                    </div>
                    <div>
                        <small class="text-muted">Radius Presensi</small>
                        <div class="fw-bold">{{ $pengaturan->radius_presensi }} Meter</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Riwayat Presensi -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Riwayat Presensi 7 Hari Terakhir</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatPresensi as $presensi)
                                <tr>
                                    <td>{{ $presensi->tanggal->format('d M Y') }}</td>
                                    <td>
                                        @if($presensi->waktu_masuk)
                                            {{ $presensi->waktu_masuk->format('H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($presensi->waktu_keluar)
                                            {{ $presensi->waktu_keluar->format('H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($presensi->status === 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($presensi->status === 'terlambat')
                                            <span class="badge bg-warning">Terlambat</span>
                                        @elseif($presensi->status === 'izin')
                                            <span class="badge bg-info">Izin</span>
                                        @else
                                            <span class="badge bg-danger">Alpa</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada riwayat presensi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Riwayat Izin -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Riwayat Izin Terbaru</h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @forelse($izinTerbaru as $izin)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-secondary">{{ $izin->getJenisIzinLabel() }}</span>
                            @if($izin->status_izin === 'menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($izin->status_izin === 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </div>
                        <div class="small text-muted mb-1">
                            <i class="bi bi-calendar"></i>
                            {{ $izin->waktu_izin->format('d M Y H:i') }}
                        </div>
                        <div class="small">{{ Str::limit($izin->keterangan, 100) }}</div>
                        <a href="{{ route('izin.show', $izin) }}" class="btn btn-sm btn-outline-primary mt-2">
                            Lihat Detail
                        </a>
                    </div>
                    @empty
                    <p class="text-muted text-center">Belum ada riwayat izin</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection