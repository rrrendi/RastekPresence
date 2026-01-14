@extends('layouts.app')

@section('title', 'Rekap Presensi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Rekap Presensi</h4>
        <button type="button" class="btn btn-success" onclick="exportExcel()">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </button>
    </div>
    
    <!-- Statistik -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Hadir</p>
                            <h3 class="mb-0">{{ $totalHadir }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 2rem;">
                            <i class="bi bi-check-circle"></i>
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
                            <h3 class="mb-0">{{ $totalTerlambat }}</h3>
                        </div>
                        <div class="text-warning" style="font-size: 2rem;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Izin</p>
                            <h3 class="mb-0">{{ $totalIzin }}</h3>
                        </div>
                        <div class="text-info" style="font-size: 2rem;">
                            <i class="bi bi-file-earmark-text"></i>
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
                            <p class="text-muted mb-1">Alpa</p>
                            <h3 class="mb-0">{{ $totalAlpa }}</h3>
                        </div>
                        <div class="text-danger" style="font-size: 2rem;">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" id="formFilter">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggalMulai }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tanggalSelesai }}">
                    </div>
                    
                    @if(Auth::user()->peran === 'admin')
                    <div class="col-md-3">
                        <label class="form-label">Pegawai</label>
                        <select name="user_id" class="form-select">
                            <option value="">Semua Pegawai</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('rekap.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Tabel Rekap -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            @if(Auth::user()->peran === 'admin')
                            <th>Nama</th>
                            @endif
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($presensis as $index => $presensi)
                        <tr>
                            <td>{{ $presensis->firstItem() + $index }}</td>
                            @if(Auth::user()->peran === 'admin')
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $presensi->user->foto_profil ? asset('storage/' . $presensi->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($presensi->user->nama) }}" 
                                         class="rounded-circle me-2" 
                                         width="32" 
                                         height="32">
                                    {{ $presensi->user->nama }}
                                </div>
                            </td>
                            @endif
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
                            <td>{{ $presensi->getDurasiKerja() }}</td>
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
                            <td>
                                <a href="{{ route('rekap.detail', $presensi->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data presensi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-3">
                {{ $presensis->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function exportExcel() {
        // Ambil parameter dari form filter
        const form = document.getElementById('formFilter');
        const formData = new FormData(form);
        
        // Buat URL dengan query string
        const params = new URLSearchParams(formData);
        window.location.href = '{{ route("rekap.export") }}?' + params.toString();
    }
</script>
@endpush
@endsection