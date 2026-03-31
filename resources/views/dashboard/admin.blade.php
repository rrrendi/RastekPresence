@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-white rounded-4" style="background: linear-gradient(135deg, #0f172a 0%, #334155 100%);">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="mb-3 mb-md-0 text-center text-md-start">
                        <h4 class="mb-1 fw-bold">Selamat Datang di Panel Admin, {{ Auth::user()->nama }}! 🚀</h4>
                        <p class="mb-0 text-white-50">Pantau aktivitas kehadiran dan kelola sistem operasional hari ini.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm fs-6 fw-normal">
                            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                        </span>
                        <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm fs-6 fw-normal" id="liveClock">
                            <i class="bi bi-clock me-1"></i> 00:00:00
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Total Pegawai</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\User::where('peran', 'pegawai')->count() }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Hadir Hari Ini</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\Presensi::whereDate('tanggal', today())->count() }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-check2-circle fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Izin Tertunda</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\Izin::where('status_izin', 'menunggu')->count() }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-envelope-paper fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-danger border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fw-medium">Belum Absen</p>
                            @php
                                $totalPegawai = \App\Models\User::where('peran', 'pegawai')->count();
                                $totalHadir = \App\Models\Presensi::whereDate('tanggal', today())->count();
                                $belumAbsen = $totalPegawai - $totalHadir;
                            @endphp
                            <h3 class="mb-0 fw-bold">{{ $belumAbsen > 0 ? $belumAbsen : 0 }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-dash fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                    <a href="{{ route('users.index') }}" class="btn btn-primary px-4 rounded-pill shadow-sm">
                        <i class="bi bi-people-fill me-1"></i> Kelola Pegawai
                    </a>
                    <a href="{{ route('pengaturan.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                        <i class="bi bi-gear-fill me-1"></i> Atur Jam & Radius
                    </a>
                    <a href="{{ route('izin.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                        <i class="bi bi-card-checklist me-1"></i> Data Izin & Cuti
                    </a>
                    <a href="{{ route('rekap.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Rekap Bulanan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-activity text-primary me-2"></i>Presensi Masuk Hari Ini</h6>
                    <a href="{{ route('rekap.index') }}" class="text-decoration-none small text-primary fw-medium">Lihat Semua Data <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 text-start ps-4">Pegawai</th>
                                    <th class="py-3">Jam Masuk</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Lokasi (GPS)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $presensiHariIniList = \App\Models\Presensi::with('user')
                                        ->whereDate('tanggal', today())
                                        ->orderBy('waktu_masuk', 'desc')
                                        ->take(6)
                                        ->get();
                                @endphp
                                
                                @forelse($presensiHariIniList as $p)
                                <tr>
                                    <td class="py-3 text-start ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 40px; height: 40px;">
                                                {{ substr($p->user->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $p->user->nama }}</div>
                                                <div class="small text-muted">{{ $p->user->jabatan }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 fw-bold text-dark">
                                        {{ $p->waktu_masuk ? $p->waktu_masuk->format('H:i') : '-' }}
                                    </td>
                                    <td class="py-3">
                                        @if($p->status === 'hadir')
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Tepat Waktu</span>
                                        @elseif($p->status === 'terlambat')
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill text-dark">Terlambat</span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">{{ ucfirst($p->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $p->latitude_masuk }},{{ $p->longitude_masuk }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                            <i class="bi bi-geo-alt-fill me-1"></i> Peta
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                        Belum ada pegawai yang melakukan presensi hari ini
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-bell-fill text-warning me-2"></i>Perlu Tindakan</h6>
                    @php
                        $izinPending = \App\Models\Izin::with('user')
                            ->where('status_izin', 'menunggu')
                            ->orderBy('created_at', 'asc')
                            ->take(4)
                            ->get();
                    @endphp
                    @if($izinPending->count() > 0)
                        <span class="badge bg-danger rounded-pill">{{ $izinPending->count() }} Baru</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    @forelse($izinPending as $izin)
                    <div class="border rounded-3 p-3 mb-3 bg-light position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-bold text-dark">{{ $izin->user->nama }}</div>
                            <span class="badge bg-secondary px-2 py-1">{{ $izin->getJenisIzinLabel() }}</span>
                        </div>
                        <div class="small text-muted mb-2">
                            <i class="bi bi-calendar-event me-1"></i> Tgl Izin: {{ $izin->waktu_izin->format('d M Y') }}
                        </div>
                        <p class="small text-dark fst-italic mb-3">"{{ Str::limit($izin->keterangan, 50) }}"</p>
                        <a href="{{ route('izin.index') }}" class="btn btn-sm btn-warning w-100 rounded-pill fw-medium">Review & Validasi Izin</a>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-check2-circle text-success opacity-50 mb-3" style="font-size: 3rem;"></i>
                        <h6 class="fw-bold text-dark">Semua Tuntas!</h6>
                        <p class="text-muted mb-0 small">Tidak ada pengajuan izin yang menunggu persetujuan dari Anda saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Script Sederhana untuk Jam Live di Banner
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('liveClock').innerHTML = '<i class="bi bi-clock me-1"></i> ' + hours + ':' + minutes + ':' + seconds;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
@endpush
@endsection