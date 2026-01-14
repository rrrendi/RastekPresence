@extends('layouts.app')

@section('title', 'Detail Izin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-file-earmark-text text-primary"></i>
                            Detail Izin
                        </h5>
                        @if($izin->status_izin === 'menunggu')
                            <span class="badge bg-warning">Menunggu Persetujuan</span>
                        @elseif($izin->status_izin === 'disetujui')
                            <span class="badge bg-success">Disetujui</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Data Pegawai -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <img src="{{ $izin->user->foto_profil ? asset('storage/' . $izin->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($izin->user->nama) }}" 
                                 class="img-fluid rounded-circle" 
                                 alt="Foto Profil">
                        </div>
                        <div class="col-md-9">
                            <h5>{{ $izin->user->nama }}</h5>
                            <p class="mb-1 text-muted">{{ $izin->user->jabatan }} - {{ $izin->user->divisi }}</p>
                            <p class="mb-0 text-muted">
                                <i class="bi bi-envelope"></i> {{ $izin->user->email }}
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Informasi Izin -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Jenis Izin</label>
                            <p class="fw-bold">
                                <span class="badge bg-secondary">{{ $izin->getJenisIzinLabel() }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Tipe Izin</label>
                            <p class="fw-bold">{{ $izin->getTipeIzinLabel() }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Waktu Izin</label>
                            <p class="fw-bold">
                                <i class="bi bi-calendar"></i>
                                {{ $izin->waktu_izin->format('d M Y H:i') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Tanggal Pengajuan</label>
                            <p class="fw-bold">
                                <i class="bi bi-clock"></i>
                                {{ $izin->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-muted">Keterangan</label>
                        <div class="p-3 bg-light rounded">
                            {{ $izin->keterangan }}
                        </div>
                    </div>
                    
                    <!-- Foto Bukti -->
                    @if($izin->foto_bukti)
                    <div class="mb-3">
                        <label class="text-muted">Foto Bukti</label>
                        <div>
                            <a href="{{ asset('storage/' . $izin->foto_bukti) }}" target="_blank">
                                <img src="{{ asset('storage/' . $izin->foto_bukti) }}" 
                                     alt="Foto Bukti" 
                                     class="img-fluid rounded"
                                     style="max-height: 400px; cursor: pointer;">
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Alasan Penolakan (jika ditolak) -->
                    @if($izin->status_izin === 'ditolak' && $izin->alasan_penolakan)
                    <div class="alert alert-danger">
                        <h6 class="mb-2">
                            <i class="bi bi-x-circle"></i>
                            Alasan Penolakan
                        </h6>
                        <p class="mb-0">{{ $izin->alasan_penolakan }}</p>
                    </div>
                    @endif
                    
                    <!-- Tombol Aksi Admin -->
                    @if(Auth::user()->peran === 'admin' && $izin->status_izin === 'menunggu')
                    <hr>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success" onclick="setujuiIzin()">
                            <i class="bi bi-check-circle"></i> Setujui Izin
                        </button>
                        <button type="button" class="btn btn-danger" onclick="tolakIzin()">
                            <i class="bi bi-x-circle"></i> Tolak Izin
                        </button>
                    </div>
                    @endif
                    
                    <!-- Tombol Kembali -->
                    <div class="mt-3">
                        <a href="{{ route('izin.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tolak Izin -->
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Izin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('izin.tolak', $izin) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_penolakan" class="form-control" rows="4" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Izin</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function setujuiIzin() {
        if (confirm('Apakah Anda yakin ingin menyetujui izin ini?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("izin.setujui", $izin) }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            form.appendChild(csrfToken);
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    function tolakIzin() {
        const modal = new bootstrap.Modal(document.getElementById('modalTolak'));
        modal.show();
    }
</script>
@endpush
@endsection