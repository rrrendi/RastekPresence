@extends('layouts.app')

@section('title', 'Presensi')

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- Form Presensi -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-check text-primary"></i>
                        Presensi Hari Ini
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Informasi Waktu -->
                    <div class="alert alert-info mb-4">
                        <div class="row text-center">
                            <div class="col-md-6">
                                <i class="bi bi-sunrise"></i> <strong>Jam Masuk:</strong> {{ $pengaturan->jam_masuk }}
                            </div>
                            <div class="col-md-6">
                                <i class="bi bi-sunset"></i> <strong>Jam Keluar:</strong> {{ $pengaturan->jam_keluar }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status Presensi -->
                    @if($presensiHariIni)
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 @if($presensiHariIni->waktu_masuk) bg-light @endif">
                                    <h6 class="mb-2">
                                        <i class="bi bi-box-arrow-in-right text-success"></i>
                                        Presensi Masuk
                                    </h6>
                                    @if($presensiHariIni->waktu_masuk)
                                        <h4 class="text-success">{{ $presensiHariIni->waktu_masuk->format('H:i:s') }}</h4>
                                        <small class="text-muted">
                                            @if($presensiHariIni->status === 'terlambat')
                                                <span class="text-warning">Terlambat {{ $presensiHariIni->hitungKeterlambatan() }} menit</span>
                                            @else
                                                <span class="text-success">Tepat waktu</span>
                                            @endif
                                        </small>
                                    @else
                                        <p class="text-muted mb-0">Belum melakukan presensi masuk</p>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 @if($presensiHariIni->waktu_keluar) bg-light @endif">
                                    <h6 class="mb-2">
                                        <i class="bi bi-box-arrow-right text-danger"></i>
                                        Presensi Keluar
                                    </h6>
                                    @if($presensiHariIni->waktu_keluar)
                                        <h4 class="text-danger">{{ $presensiHariIni->waktu_keluar->format('H:i:s') }}</h4>
                                        <small class="text-muted">Durasi: {{ $presensiHariIni->getDurasiKerja() }}</small>
                                    @else
                                        <p class="text-muted mb-0">Belum melakukan presensi keluar</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Tombol Presensi -->
                    <div class="row g-3">
                        @if(!$presensiHariIni || !$presensiHariIni->waktu_masuk)
                        <div class="col-md-6">
                            <button type="button" class="btn btn-success w-100 btn-lg" onclick="presensiMasuk()">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Presensi Masuk
                            </button>
                        </div>
                        @endif
                        
                        @if($presensiHariIni && $presensiHariIni->waktu_masuk && !$presensiHariIni->waktu_keluar)
                        <div class="col-md-6">
                            <button type="button" class="btn btn-danger w-100 btn-lg" onclick="presensiKeluar()">
                                <i class="bi bi-box-arrow-right"></i>
                                Presensi Keluar
                            </button>
                        </div>
                        
                        <div class="col-md-6">
                            <button type="button" class="btn btn-warning w-100 btn-lg" onclick="izinKeluarSebentar()">
                                <i class="bi bi-clock-history"></i>
                                Izin Keluar Sebentar
                            </button>
                        </div>
                        
                        <div class="col-md-6">
                            <button type="button" class="btn btn-info w-100 btn-lg" onclick="kembaliMasuk()">
                                <i class="bi bi-arrow-return-left"></i>
                                Kembali Masuk
                            </button>
                        </div>
                        @endif
                    </div>
                    
                    @if($presensiHariIni && $presensiHariIni->waktu_keluar)
                    <div class="alert alert-success mt-4 text-center">
                        <i class="bi bi-check-circle"></i>
                        <strong>Presensi hari ini sudah lengkap!</strong>
                        <p class="mb-0">Terima kasih atas kerja keras Anda hari ini.</p>
                    </div>
                    @endif
                    
                    <!-- Info Lokasi -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="mb-2">
                            <i class="bi bi-geo-alt text-danger"></i>
                            Lokasi Anda
                        </h6>
                        <div id="location-status" class="text-muted">
                            <div class="spinner-border spinner-border-sm me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            Mengambil lokasi...
                        </div>
                        <div id="location-info" class="mt-2 small text-muted"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Log Aktivitas & Riwayat -->
        <div class="col-lg-5">
            <!-- Log Aktivitas Hari Ini -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul text-primary"></i>
                        Log Aktivitas Hari Ini
                    </h5>
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                    @forelse($logHariIni as $log)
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
                    <p class="text-muted text-center">Belum ada aktivitas hari ini</p>
                    @endforelse
                </div>
            </div>
            
            <!-- Riwayat Presensi -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history text-primary"></i>
                        Riwayat Presensi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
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
                                    <td class="small">{{ $presensi->tanggal->format('d/m') }}</td>
                                    <td class="small">
                                        {{ $presensi->waktu_masuk ? $presensi->waktu_masuk->format('H:i') : '-' }}
                                    </td>
                                    <td class="small">
                                        {{ $presensi->waktu_keluar ? $presensi->waktu_keluar->format('H:i') : '-' }}
                                    </td>
                                    <td>
                                        @if($presensi->status === 'hadir')
                                            <span class="badge bg-success">H</span>
                                        @elseif($presensi->status === 'terlambat')
                                            <span class="badge bg-warning">T</span>
                                        @elseif($presensi->status === 'izin')
                                            <span class="badge bg-info">I</span>
                                        @else
                                            <span class="badge bg-danger">A</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted small">Belum ada riwayat</td>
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
<script>
    let userLatitude = null;
    let userLongitude = null;
    const kantorLat = {{ $pengaturan->latitude_kantor ?? 0 }};
    const kantorLon = {{ $pengaturan->longitude_kantor ?? 0 }};
    const radiusPresensi = {{ $pengaturan->radius_presensi }};
    
    // Ambil lokasi user
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                userLatitude = position.coords.latitude;
                userLongitude = position.coords.longitude;
                
                const jarak = hitungJarak(userLatitude, userLongitude, kantorLat, kantorLon);
                
                document.getElementById('location-status').innerHTML = 
                    '<i class="bi bi-geo-alt-fill text-success"></i> Lokasi berhasil diambil';
                
                document.getElementById('location-info').innerHTML = 
                    'Jarak dari kantor: <strong>' + Math.round(jarak) + ' meter</strong>' +
                    (jarak > radiusPresensi ? 
                        '<br><span class="text-danger"><i class="bi bi-exclamation-triangle"></i> Anda berada di luar radius presensi!</span>' : 
                        '<br><span class="text-success"><i class="bi bi-check-circle"></i> Anda berada dalam radius presensi</span>');
            },
            function(error) {
                document.getElementById('location-status').innerHTML = 
                    '<i class="bi bi-exclamation-triangle text-danger"></i> Gagal mengambil lokasi';
                document.getElementById('location-info').innerHTML = 
                    '<span class="text-danger">Pastikan GPS/lokasi aktif di browser Anda</span>';
            }
        );
    }
    
    // Hitung jarak menggunakan Haversine formula
    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371000; // Radius bumi dalam meter
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }
    
    // Presensi Masuk
    function presensiMasuk() {
        if (!userLatitude || !userLongitude) {
            alert('Lokasi belum tersedia. Pastikan GPS aktif.');
            return;
        }
        
        const formData = new FormData();
        formData.append('latitude', userLatitude);
        formData.append('longitude', userLongitude);
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch('{{ route("presensi.masuk") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            location.reload();
        })
        .catch(error => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // Presensi Keluar
    function presensiKeluar() {
        if (!userLatitude || !userLongitude) {
            alert('Lokasi belum tersedia. Pastikan GPS aktif.');
            return;
        }
        
        if (!confirm('Apakah Anda yakin ingin melakukan presensi keluar?')) {
            return;
        }
        
        const formData = new FormData();
        formData.append('latitude', userLatitude);
        formData.append('longitude', userLongitude);
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch('{{ route("presensi.keluar") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            location.reload();
        })
        .catch(error => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // Izin Keluar Sebentar
    function izinKeluarSebentar() {
        if (!userLatitude || !userLongitude) {
            alert('Lokasi belum tersedia. Pastikan GPS aktif.');
            return;
        }
        
        const keterangan = prompt('Keterangan izin keluar:');
        if (!keterangan) return;
        
        const formData = new FormData();
        formData.append('latitude', userLatitude);
        formData.append('longitude', userLongitude);
        formData.append('keterangan', keterangan);
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch('{{ route("presensi.izin-keluar-sebentar") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            location.reload();
        })
        .catch(error => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // Kembali Masuk
    function kembaliMasuk() {
        if (!userLatitude || !userLongitude) {
            alert('Lokasi belum tersedia. Pastikan GPS aktif.');
            return;
        }
        
        const formData = new FormData();
        formData.append('latitude', userLatitude);
        formData.append('longitude', userLongitude);
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch('{{ route("presensi.kembali-masuk") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            location.reload();
        })
        .catch(error => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
</script>
@endpush
@endsection