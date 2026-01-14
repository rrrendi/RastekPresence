@extends('layouts.app')

@section('title', 'Daftar Izin')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Izin</h4>
        <a href="{{ route('izin.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajukan Izin Baru
        </a>
    </div>
    
    <!-- Filter (Admin Only) -->
    @if(Auth::user()->peran === 'admin')
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis Izin</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="sakit">Sakit</option>
                        <option value="kuliah">Kuliah</option>
                        <option value="keperluan_lain">Keperluan Lain</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
    
    <!-- Daftar Izin -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            @if(Auth::user()->peran === 'admin')
                            <th>Nama Pegawai</th>
                            @endif
                            <th>Jenis Izin</th>
                            <th>Waktu Izin</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($izins as $index => $izin)
                        <tr>
                            <td>{{ $izins->firstItem() + $index }}</td>
                            @if(Auth::user()->peran === 'admin')
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $izin->user->foto_profil ? asset('storage/' . $izin->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($izin->user->nama) }}" 
                                         class="rounded-circle me-2" 
                                         width="32" 
                                         height="32">
                                    {{ $izin->user->nama }}
                                </div>
                            </td>
                            @endif
                            <td>
                                <span class="badge bg-secondary">{{ $izin->getJenisIzinLabel() }}</span>
                            </td>
                            <td>{{ $izin->waktu_izin->format('d M Y H:i') }}</td>
                            <td>{{ $izin->getTipeIzinLabel() }}</td>
                            <td>
                                @if($izin->status_izin === 'menunggu')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($izin->status_izin === 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('izin.show', $izin) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data izin</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-3">
                {{ $izins->links() }}
            </div>
        </div>
    </div>
</div>
@endsection