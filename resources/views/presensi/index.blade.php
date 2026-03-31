@extends('layouts.app')

@section('title', 'Presensi')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-calendar-check-fill text-primary me-2"></i>
                        Presensi Hari Ini
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <div class="alert alert-info mb-4 border-0" style="background-color: #e0f2fe; color: #0284c7;">
                        <div class="row text-center">
                            <div class="col-md-6 border-end border-info">
                                <i class="bi bi-sunrise-fill me-1"></i> <strong>Jam Masuk:</strong> {{ $pengaturan->jam_masuk }}
                            </div>
                            <div class="col-md-6">
                                <i class="bi bi-sunset-fill me-1"></i> <strong>Jam Keluar:</strong> {{ $pengaturan->jam_keluar }}
                            </div>
                        </div>
                    </div>
                    
                    @if($presensiHariIni)
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="border rounded-3 p-3 @if($presensiHariIni->waktu_masuk) bg-light @endif h-100">
                                    <h6 class="mb-2 text-muted fw-bold">
                                        <i class="bi bi-box-arrow-in-right text-success me-1"></i>
                                        Waktu Masuk
                                    </h6>
                                    @if($presensiHariIni->waktu_masuk)
                                        <h3 class="text-success fw-bold">{{ $presensiHariIni->waktu_masuk->format('H:i:s') }}</h3>
                                        <div class="mt-1">
                                            @if($presensiHariIni->status === 'terlambat')
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock-history"></i> Terlambat {{ $presensiHariIni->hitungKeterlambatan() }}</span>
                                            @else
                                                <span class="badge bg-success"><i class="bi bi-check2-all"></i> Tepat Waktu</span>
                                            @endif
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Belum melakukan presensi masuk</p>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="border rounded-3 p-3 @if($presensiHariIni->waktu_keluar) bg-light @endif h-100">
                                    <h6 class="mb-2 text-muted fw-bold">
                                        <i class="bi bi-box-arrow-right text-danger me-1"></i>
                                        Waktu Keluar
                                    </h6>
                                    @if($presensiHariIni->waktu_keluar)
                                        <h3 class="text-danger fw-bold">{{ $presensiHariIni->waktu_keluar->format('H:i:s') }}</h3>
                                        <div class="mt-1">
                                            <span class="badge bg-secondary"><i class="bi bi-hourglass-split"></i> Durasi: {{ $presensiHariIni->getDurasiKerja() }}</span>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Belum melakukan presensi keluar</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @php
                        $lastActivity = null;
                        if(isset($logHariIni) && $logHariIni->count() > 0) {
                            $lastActivity = $logHariIni->first()->jenis_aktivitas;
                        }
                    @endphp

                    <div class="row g-3">
                        @if(!$presensiHariIni || !$presensiHariIni->waktu_masuk)
                        <div class="col-md-12">
                            <button type="button" id="btnMasuk" class="btn btn-success w-100 btn-lg shadow-sm fw-bold py-3" onclick="presensiMasuk()">
                                <i class="bi bi-fingerprint fs-4 d-block mb-1"></i>
                                KETUK UNTUK MASUK
                            </button>
                        </div>
                        @endif
                        
                        @if($presensiHariIni && $presensiHariIni->waktu_masuk && !$presensiHariIni->waktu_keluar)
                            
                            @if($lastActivity === 'izin_keluar')
                                <div class="col-md-12">
                                    <button type="button" id="btnSelesaiJeda" class="btn btn-info w-100 btn-lg shadow-sm text-white fw-bold py-3" onclick="kembaliMasuk()">
                                        <i class="bi bi-arrow-return-left fs-4 d-block mb-1"></i>
                                        SELESAI ISTIRAHAT / LANJUT KERJA
                                    </button>
                                </div>
                            @else
                                <div class="col-md-6">
                                    <button type="button" id="btnJeda" class="btn btn-warning w-100 btn-lg shadow-sm fw-bold py-3" onclick="izinKeluarSebentar()">
                                        <i class="bi bi-cup-hot fs-4 d-block mb-1"></i>
                                        MULAI ISTIRAHAT
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" id="btnPulang" class="btn btn-danger w-100 btn-lg shadow-sm fw-bold py-3" onclick="presensiKeluar()">
                                        <i class="bi bi-box-arrow-right fs-4 d-block mb-1"></i>
                                        PRESENSI PULANG
                                    </button>
                                </div>
                            @endif

                        @endif
                    </div>
                    
                    @if($presensiHariIni && $presensiHariIni->waktu_keluar)
                    <div class="alert alert-success mt-4 text-center border-0" style="background-color: #dcfce7; color: #166534;">
                        <i class="bi bi-check-circle-fill" style="font-size: 2.5rem;"></i>
                        <h5 class="mt-3 mb-1 fw-bold">Presensi Selesai!</h5>
                        <p class="mb-0">Terima kasih atas kerja keras Anda hari ini. Hati-hati di jalan.</p>
                    </div>
                    @endif
                    
                    <div class="mt-4 p-3 bg-light rounded-3 border">
                        <h6 class="mb-2 fw-bold">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            Titik Lokasi Anda
                        </h6>
                        <div id="location-status" class="text-muted">
                            <div class="spinner-border spinner-border-sm me-2 text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            Memindai koordinat GPS...
                        </div>
                        <div id="location-info" class="mt-2 small text-muted"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="card mb-4 shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-list-check text-primary me-2"></i>
                        Aktivitas Hari Ini
                    </h5>
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                    @forelse($logHariIni as $log)
                    <div class="d-flex mb-3 pb-3 border-bottom align-items-center">
                        <div class="me-3">
                            <div class="bg-{{ $log->getBadgeColor() }} bg-opacity-10 text-{{ $log->getBadgeColor() }} rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-clock-history fs-5"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark">
                                @if($log->jenis_aktivitas === 'izin_keluar')
                                    Mulai Istirahat / Jeda
                                @elseif($log->jenis_aktivitas === 'kembali_masuk')
                                    Selesai Istirahat
                                @else
                                    {{ $log->getJenisAktivitasLabel() }}
                                @endif
                            </div>
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-clock me-1"></i>
                                Pukul {{ $log->waktu_aktivitas->format('H:i:s') }}
                            </small>
                            @if($log->keterangan)
                            <div class="small bg-light p-2 mt-2 rounded-2 text-secondary fst-italic">"{{ $log->keterangan }}"</div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x" style="font-size: 3rem; color: #dee2e6;"></i>
                        <p class="mt-3 mb-0">Belum ada aktivitas tercatat hari ini</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<form id="formAbsen" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="latitude" id="inputLat">
    <input type="hidden" name="longitude" id="inputLon">
    <input type="hidden" name="keterangan" id="inputKet">
</form>

@push('scripts')
<script>
    let userLatitude = null;
    let userLongitude = null;
    let userJarak = null; // Menyimpan jarak secara global
    const kantorLat = {{ $pengaturan->latitude_kantor ?? 0 }};
    const kantorLon = {{ $pengaturan->longitude_kantor ?? 0 }};
    const radiusPresensi = {{ $pengaturan->radius_presensi }};
    
    // Inisialisasi Lokasi
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                userLatitude = position.coords.latitude;
                userLongitude = position.coords.longitude;
                
                userJarak = hitungJarak(userLatitude, userLongitude, kantorLat, kantorLon);
                
                document.getElementById('location-status').innerHTML = 
                    '<i class="bi bi-geo-alt-fill text-success"></i> <span class="text-success fw-bold">Lokasi Anda berhasil dikunci</span>';
                
                document.getElementById('location-info').innerHTML = 
                    'Jarak dari titik kantor: <strong>' + Math.round(userJarak) + ' meter</strong>' +
                    (userJarak > radiusPresensi ? 
                        '<br><span class="text-danger fw-bold mt-1 d-block"><i class="bi bi-exclamation-triangle"></i> Anda berada di luar area presensi yang diizinkan!</span>' : 
                        '<br><span class="text-success fw-bold mt-1 d-block"><i class="bi bi-check-circle"></i> Anda berada dalam area kantor</span>');
            },
            function(error) {
                document.getElementById('location-status').innerHTML = 
                    '<i class="bi bi-exclamation-triangle-fill text-danger"></i> Gagal mendapatkan akses lokasi';
                document.getElementById('location-info').innerHTML = 
                    '<span class="text-danger">Aplikasi memerlukan akses GPS. Pastikan izin lokasi aktif di browser/perangkat Anda.</span>';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Akses GPS Ditolak',
                    text: 'Sistem tidak bisa memverifikasi kehadiran Anda tanpa GPS. Mohon aktifkan lokasi perangkat Anda.',
                    confirmButtonColor: '#0d6efd'
                });
            },
            { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
        );
    } else {
        Swal.fire('Error', 'Browser Anda tidak mendukung fitur Geolocation.', 'error');
    }
    
    // Rumus Menghitung Jarak (Meter)
    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }
    
    // Fungsi Pengiriman Data (Diperbaiki Menggunakan Form Submit Tradisional)
    function kirimDataAbsen(actionUrl, keterangan = '') {
        Swal.fire({
            title: 'Memproses Data...',
            text: 'Harap tunggu, sedang menyimpan aktivitas Anda.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Masukkan data ke form tersembunyi lalu kirim
        const form = document.getElementById('formAbsen');
        form.action = actionUrl;
        document.getElementById('inputLat').value = userLatitude;
        document.getElementById('inputLon').value = userLongitude;
        
        if(keterangan !== '') {
            document.getElementById('inputKet').value = keterangan;
        }

        form.submit();
    }

    // Fungsi Pengecekan Radius (Frontend Validation)
    function isLokasiValid() {
        if (!userLatitude || !userLongitude || userJarak === null) {
            Swal.fire('Sedang Memuat Lokasi', 'Tunggu sebentar hingga titik GPS Anda terkunci (Icon Loading selesai).', 'warning');
            return false;
        }
        
        if (userJarak > radiusPresensi) {
            Swal.fire({
                icon: 'error',
                title: 'Di Luar Area Kantor',
                text: 'Jarak Anda saat ini adalah ' + Math.round(userJarak) + ' meter. Anda harus berada dalam radius ' + radiusPresensi + ' meter untuk bisa melakukan presensi.',
                confirmButtonColor: '#dc3545'
            });
            return false;
        }

        return true;
    }

    // ==== TOMBOL AKSI ====

    function presensiMasuk() {
        if(isLokasiValid()) {
            kirimDataAbsen('{{ route("presensi.masuk") }}');
        }
    }
    
    function presensiKeluar() {
        if(isLokasiValid()) {
            Swal.fire({
                title: 'Akhiri Jam Kerja?',
                text: "Pastikan Anda sudah menyelesaikan semua pekerjaan hari ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Pulang Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    kirimDataAbsen('{{ route("presensi.keluar") }}');
                }
            });
        }
    }
    
    function izinKeluarSebentar() {
        // Untuk izin keluar sebentar tidak wajib mengecek radius (karena dia bisa saja sudah di luar untuk tugas)
        // Tapi kita pastikan GPS-nya jalan
        if (!userLatitude || !userLongitude) {
            Swal.fire('Sedang Memuat Lokasi', 'Tunggu sebentar hingga titik GPS Anda terkunci.', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'Mulai Istirahat / Jeda',
            html: `
                <div style="text-align: center; margin-bottom: 15px; font-weight: 500;">
                    Tuliskan Keterangan Singkat<br>
                    <span style="font-size: 0.85rem; color: #6c757d; font-weight: normal;">(Contoh: Istirahat Makan Siang, Ke Bank, Ke Mini Market)</span>
                </div>
            `,
            input: 'text',
            inputPlaceholder: 'Ketik alasan di sini...',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Mulai Istirahat',
            cancelButtonText: 'Batal',
            inputValidator: (value) => {
                if (!value) {
                    return 'Keterangan tidak boleh kosong!'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                kirimDataAbsen('{{ route("presensi.izin-keluar-sebentar") }}', result.value);
            }
        });
    }
    
    function kembaliMasuk() {
        if(isLokasiValid()) {
            Swal.fire({
                title: 'Selesai Istirahat?',
                text: "Waktu kerja aktif Anda akan dihitung kembali.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#0dcaf0',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Lanjut Kerja',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    kirimDataAbsen('{{ route("presensi.kembali-masuk") }}');
                }
            });
        }
    }
</script>
@endpush
@endsection