@extends('layouts.app')

@section('title', 'Detail Presensi')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-bar-graph text-primary"></i>
                        Detail Presensi - {{ $presensi->tanggal->format('d M Y') }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Data Pegawai -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <img src="{{ $presensi->user->foto_profil ? asset('storage/' . $presensi->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($presensi->user->nama) }}" 
                                 class="img-fluid rounded-circle" 
                                 alt="Foto Profil">
                        </div>
                        <div class="col-md-10">
                            <h5>{{ $presensi->user->nama }}</h5>
                            <p class="mb-1 text-muted">{{ $presensi->user->jabatan }} - {{ $presensi->user->divisi }}</p>
                            <p class="mb-0">
                                Status: 
                                @if($presensi->status === 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($presensi->status === 'terlambat')
                                    <span class="badge bg-warning">Terlambat ({{ $presensi->hitungKeterlambatan() }} menit)</span>
                                @elseif($presensi->status === 'izin')
                                    <span class="badge bg-info">Izin</span>
                                @else
                                    <span class="badge bg-danger">Alpa</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Informasi Presensi -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="mb-3">
                                        <i class="bi bi-box-arrow-in-right text-success"></i>
                                        Presensi Masuk
                                    </h6>
                                    @if($presensi->waktu_masuk)
                                        <p class="mb-2">
                                            <strong>Waktu:</strong> {{ $presensi->waktu_masuk->format('H:i:s') }}
                                        </p>
                                        <p class="mb-2">
                                            <strong>Lokasi:</strong><br>
                                            <small class="text-muted">
                                                Lat: {{ $presensi->latitude_masuk }}, 
                                                Long: {{ $presensi->longitude_masuk }}
                                            </small>
                                        </p>
                                        @if($presensi->foto_masuk)
                                        <p class="mb-0">
                                            <strong>Foto:</strong><br>
                                            <a href="{{ asset('storage/' . $presensi->foto_masuk) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $presensi->foto_masuk) }}" 
                                                     class="img-fluid rounded mt-2" 
                                                     style="max-height: 200px;">
                                            </a>
                                        </p>
                                        @endif
                                    @else
                                        <p class="text-muted">Belum presensi masuk</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="mb-3">
                                        <i class="bi bi-box-arrow-right text-danger"></i>
                                        Presensi Keluar
                                    </h6>
                                    @if($presensi->waktu_keluar)
                                        <p class="mb-2">
                                            <strong>Waktu:</strong> {{ $presensi->waktu_keluar->format('H:i:s') }}
                                        </p>
                                        <p class="mb-2">
                                            <strong>Durasi Kerja:</strong> {{ $presensi->getDurasiKerja() }}
                                        </p>
                                        <p class="mb-2">
                                            <strong>Lokasi:</strong><br>
                                            <small class="text-muted">
                                                Lat: {{ $presensi->latitude_keluar }}, 
                                                Long: {{ $presensi->longitude_keluar }}
                                            </small>
                                        </p>
                                        @if($presensi->foto_keluar)
                                        <p class="mb-0">
                                            <strong>Foto:</strong><br>
                                            <a href="{{ asset('storage/' . $presensi->foto_keluar) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $presensi->foto_keluar) }}" 
                                                     class="img-fluid rounded mt-2" 
                                                     style="max-height: 200px;">
                                            </a>
                                        </p>
                                        @endif
                                    @else
                                        <p class="text-muted">Belum presensi keluar</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Log Aktivitas -->
                    <div class="card border mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="bi bi-list-ul"></i>
                                Log Aktivitas
                            </h6>
                        </div>
                        <div class="card-body">
                            @forelse($presensi->logAktivitas as $log)
                            <div class="d-flex mb-3 pb-3 border-bottom">
                                <div class="me-3">
                                    <span class="badge bg-{{ $log->getBadgeColor() }} rounded-circle p-2">
                                        <i class="bi bi-clock"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ $log->getJenisAktivitasLabel() }}</div>
                                    <small class="text-muted">
                                        <i class="bi bi-clock"></i>
                                        {{ $log->waktu_aktivitas->format('H:i:s') }}
                                    </small>
                                    @if($log->keterangan)
                                    <div class="small text-muted mt-1">{{ $log->keterangan }}</div>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <p class="text-muted text-center mb-0">Tidak ada log aktivitas</p>
                            @endforelse
                        </div>
                    </div>
                    
                    <!-- Izin (jika ada) -->
                    @if($presensi->izins->count() > 0)
                    <div class="card border">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="bi bi-file-earmark-text"></i>
                                Riwayat Izin
                            </h6>
                        </div>
                        <div class="card-body">
                            @foreach($presensi->izins as $izin)
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-secondary">{{ $izin->getJenisIzinLabel() }}</span>
                                    @if($izin->status_izin === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($izin->status_izin === 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning">Menunggu</span>
                                    @endif
                                </div>
                                <p class="small mb-1"><strong>Waktu:</strong> {{ $izin->waktu_izin->format('d M Y H:i') }}</p>
                                <p class="small mb-0"><strong>Keterangan:</strong> {{ $izin->keterangan }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Tombol Kembali - DYNAMIC berdasarkan parameter 'from' -->
                    <div class="mt-4">
                        @if(isset($from) && $from === 'dashboard')
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('rekap.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Rekap
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection