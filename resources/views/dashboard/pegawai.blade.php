@extends('layouts.app')

@section('title', 'Dashboard Pegawai')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-white rounded-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="mb-3 mb-md-0 text-center text-md-start">
                        <h4 class="mb-1 fw-bold">Selamat Datang, {{ Auth::user()->nama }}! 👋</h4>
                        <p class="mb-0 text-white-50">{{ Auth::user()->jabatan }} - {{ Auth::user()->divisi }}</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm fs-6 fw-normal">
                            <i class="bi bi-clock me-1"></i> {{ $pengaturan->jam_masuk }} - {{ $pengaturan->jam_keluar }}
                        </span>
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm fs-6 fw-normal">
                            <i class="bi bi-geo-alt me-1"></i> Radius: {{ $pengaturan->radius_presensi }}m
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Total Hadir</p>
                            <h3 class="mb-0 fw-bold">{{ $totalHadir }} <span class="fs-6 text-muted fw-normal">Hari</span></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-calendar-check fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Keterlambatan</p>
                            <h3 class="mb-0 fw-bold">{{ $totalTerlambat }} <span class="fs-6 text-muted fw-normal">Kali</span></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-clock-history fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Total Izin</p>
                            <h3 class="mb-0 fw-bold">{{ $totalIzin }} <span class="fs-6 text-muted fw-normal">Kali</span></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-file-earmark-text fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-activity text-primary me-2"></i>Status Presensi Hari Ini
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('presensi.index') }}" class="btn btn-primary shadow-sm px-4 rounded-pill">
                            <i class="bi bi-fingerprint me-1"></i> Buka Mesin Absen
                        </a>
                        <a href="{{ route('izin.create') }}" class="btn btn-outline-secondary px-3 rounded-pill">
                            <i class="bi bi-pencil-square me-1"></i> Ajukan Izin
                        </a>
                        <a href="{{ route('rekap.index') }}" class="btn btn-outline-secondary px-3 rounded-pill">
                            <i class="bi bi-journal-text"></i> Rekap
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($presensiHariIni)
                        <div class="row g-4 text-center">
                            <div class="col-md-6">
                                <div class="p-4 border border-success border-opacity-25 bg-success bg-opacity-10 rounded-4 h-100">
                                    <h6 class="text-success fw-bold mb-3">WAKTU MASUK</h6>
                                    @if($presensiHariIni->waktu_masuk)
                                        <h2 class="text-success fw-bolder mb-2">{{ $presensiHariIni->waktu_masuk->format('H:i') }}</h2>
                                        @if($presensiHariIni->status === 'terlambat')
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                                <i class="bi bi-exclamation-triangle me-1"></i> Terlambat {{ $presensiHariIni->hitungKeterlambatan() }}
                                            </span>
                                        @else
                                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                                <i class="bi bi-check-circle me-1"></i> Tepat waktu
                                            </span>
                                        @endif
                                    @else
                                        <h4 class="text-muted fw-normal mb-0">Belum Absen</h4>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="p-4 border border-danger border-opacity-25 bg-danger bg-opacity-10 rounded-4 h-100">
                                    <h6 class="text-danger fw-bold mb-3">WAKTU PULANG</h6>
                                    @if($presensiHariIni->waktu_keluar)
                                        <h2 class="text-danger fw-bolder mb-2">{{ $presensiHariIni->waktu_keluar->format('H:i') }}</h2>
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                            <i class="bi bi-hourglass-split me-1"></i> Durasi: {{ $presensiHariIni->getDurasiKerja() }}
                                        </span>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-50">
                                            <h4 class="text-muted fw-normal mb-0">Belum Absen</h4>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                            <i class="bi bi-calendar-x text-secondary opacity-50" style="font-size: 3.5rem;"></i>
                            <h5 class="mt-3 text-secondary fw-bold">Anda belum melakukan presensi hari ini</h5>
                            <p class="text-muted mb-0">Silakan klik tombol "Buka Mesin Absen" di atas untuk mencatat kehadiran.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom pt-4 pb-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat 7 Hari Terakhir</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Masuk</th>
                                    <th class="py-3">Keluar</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatPresensi as $presensi)
                                <tr>
                                    <td class="py-3">{{ $presensi->tanggal->format('d M Y') }}</td>
                                    <td class="py-3 fw-bold text-success">
                                        {{ $presensi->waktu_masuk ? $presensi->waktu_masuk->format('H:i') : '-' }}
                                    </td>
                                    <td class="py-3 fw-bold text-danger">
                                        {{ $presensi->waktu_keluar ? $presensi->waktu_keluar->format('H:i') : '-' }}
                                    </td>
                                    <td class="py-3">
                                        @if($presensi->status === 'hadir')
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Hadir</span>
                                        @elseif($presensi->status === 'terlambat')
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill text-dark">Terlambat</span>
                                        @elseif($presensi->status === 'izin')
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">Izin</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Alpa</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">Belum ada riwayat presensi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom pt-4 pb-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-envelope-paper me-2 text-warning"></i>Status Izin Terbaru</h6>
                </div>
                <div class="card-body p-4" style="max-height: 400px; overflow-y: auto;">
                    @forelse($izinTerbaru as $izin)
                    <div class="border rounded-3 p-3 mb-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary px-2 py-1">{{ $izin->getJenisIzinLabel() }}</span>
                            @if($izin->status_izin === 'menunggu')
                                <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Menunggu</span>
                            @elseif($izin->status_izin === 'disetujui')
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Disetujui</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Ditolak</span>
                            @endif
                        </div>
                        <div class="small fw-bold text-dark mb-1">
                            <i class="bi bi-calendar-event text-muted me-1"></i>
                            {{ $izin->waktu_izin->format('d M Y') }}
                        </div>
                        <p class="small text-muted mb-0 fst-italic">"{{ Str::limit($izin->keterangan, 60) }}"</p>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-folder-x text-muted opacity-50 mb-2" style="font-size: 2.5rem;"></i>
                        <p class="text-muted mb-0">Belum ada riwayat pengajuan izin</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection