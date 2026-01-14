@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pegawai</p>
                            <h3 class="mb-0">{{ $totalPegawai }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 2.5rem;">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Sudah Presensi</p>
                            <h3 class="mb-0">{{ $sudahPresensi }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 2.5rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Belum Presensi</p>
                            <h3 class="mb-0">{{ $belumPresensi }}</h3>
                        </div>
                        <div class="text-danger" style="font-size: 2.5rem;">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Terlambat</p>
                            <h3 class="mb-0">{{ $terlambat }}</h3>
                        </div>
                        <div class="text-warning" style="font-size: 2.5rem;">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart dan Tabel -->
    <div class="row g-4">
        <!-- Chart Presensi -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Grafik Presensi 7 Hari Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartPresensi" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Izin Menunggu -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Izin Menunggu</h5>
                    <span class="badge bg-warning">{{ $izinMenunggu }}</span>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @forelse($izinMenungguList as $izin)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <img src="{{ $izin->user->foto_profil ? asset('storage/' . $izin->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($izin->user->nama) }}"
                            class="rounded-circle me-3"
                            width="40"
                            height="40">
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $izin->user->nama }}</div>
                            <small class="text-muted">{{ $izin->getJenisIzinLabel() }}</small>
                        </div>
                        <a href="{{ route('izin.show', $izin) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                    @empty
                    <p class="text-muted text-center">Tidak ada izin menunggu</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Presensi Hari Ini -->
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Presensi Hari Ini</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Waktu Masuk</th>
                                    <th>Waktu Keluar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($presensiHariIni as $index => $presensi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $presensi->user->foto_profil ? asset('storage/' . $presensi->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($presensi->user->nama) }}"
                                                class="rounded-circle me-2"
                                                width="32"
                                                height="32">
                                            {{ $presensi->user->nama }}
                                        </div>
                                    </td>
                                    <td>{{ $presensi->user->jabatan }}</td>
                                    <td>
                                        @if($presensi->waktu_masuk)
                                        <i class="bi bi-clock text-success"></i>
                                        {{ $presensi->waktu_masuk->format('H:i') }}
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($presensi->waktu_keluar)
                                        <i class="bi bi-clock text-danger"></i>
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
                                    <!-- Di bagian tabel, update kolom Aksi -->
                                    <td>
                                        <a href="{{ route('rekap.detail', ['id' => $presensi->id, 'from' => 'dashboard']) }}"
                                            class="btn btn-sm btn-info"
                                            title="Lihat Detail & Log Aktivitas">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada presensi hari ini</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart Presensi
    const ctx = document.getElementById('chartPresensi').getContext('2d');

    // Data dari controller - PERBAIKAN
    const chartDataFromServer = <?php echo json_encode($chartData); ?>;
    const chartLabels = chartDataFromServer.map(item => item.tanggal);
    const chartValues = chartDataFromServer.map(item => item.hadir);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Hadir',
                data: chartValues,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection