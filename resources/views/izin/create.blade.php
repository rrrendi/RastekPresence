@extends('layouts.app')

@section('title', 'Ajukan Izin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-plus text-primary"></i>
                        Form Pengajuan Izin
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data" id="formIzin">
                        @csrf
                        
                        <!-- Jenis Izin -->
                        <div class="mb-3">
                            <label class="form-label">Jenis Izin <span class="text-danger">*</span></label>
                            <select name="jenis_izin" class="form-select @error('jenis_izin') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Izin --</option>
                                <option value="sakit" {{ old('jenis_izin') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="kuliah" {{ old('jenis_izin') == 'kuliah' ? 'selected' : '' }}>Kuliah</option>
                                <option value="keperluan_lain" {{ old('jenis_izin') == 'keperluan_lain' ? 'selected' : '' }}>Keperluan Lain</option>
                            </select>
                            @error('jenis_izin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Tipe Izin -->
                        <div class="mb-3">
                            <label class="form-label">Tipe Izin <span class="text-danger">*</span></label>
                            <select name="tipe_izin" class="form-select @error('tipe_izin') is-invalid @enderror" required>
                                <option value="">-- Pilih Tipe Izin --</option>
                                <option value="sebelum_masuk" {{ old('tipe_izin') == 'sebelum_masuk' ? 'selected' : '' }}>Sebelum Masuk (Izin tidak masuk kerja)</option>
                                <option value="saat_kerja" {{ old('tipe_izin') == 'saat_kerja' ? 'selected' : '' }}>Saat Kerja (Izin di tengah jam kerja)</option>
                            </select>
                            @error('tipe_izin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i>
                                Pilih "Sebelum Masuk" jika tidak bisa masuk kerja hari ini. Pilih "Saat Kerja" jika sudah presensi masuk.
                            </small>
                        </div>
                        
                        <!-- Waktu Izin -->
                        <div class="mb-3">
                            <label class="form-label">Waktu Izin <span class="text-danger">*</span></label>
                            <input type="datetime-local" 
                                   name="waktu_izin" 
                                   class="form-control @error('waktu_izin') is-invalid @enderror" 
                                   value="{{ old('waktu_izin', now()->format('Y-m-d\TH:i')) }}"
                                   required>
                            @error('waktu_izin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label class="form-label">Keterangan <span class="text-danger">*</span></label>
                            <textarea name="keterangan" 
                                      class="form-control @error('keterangan') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Jelaskan alasan izin Anda secara detail..."
                                      required>{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Foto Bukti -->
                        <div class="mb-3">
                            <label class="form-label">Foto Bukti <span class="text-danger">*</span></label>
                            <input type="file" 
                                   name="foto_bukti" 
                                   class="form-control @error('foto_bukti') is-invalid @enderror" 
                                   accept="image/*"
                                   onchange="previewImage(event)"
                                   required>
                            @error('foto_bukti')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i>
                                Upload foto bukti: surat dokter (sakit), foto di kelas (kuliah), atau bukti lainnya. Max 2MB.
                            </small>
                            
                            <!-- Preview Image -->
                            <div class="mt-3" id="imagePreview" style="display: none;">
                                <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        </div>
                        
                        <!-- Lokasi (Hidden) -->
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        
                        <!-- Info Lokasi -->
                        <div class="alert alert-info">
                            <h6 class="mb-2">
                                <i class="bi bi-geo-alt"></i>
                                Lokasi Anda
                            </h6>
                            <div id="location-status" class="text-muted">
                                <div class="spinner-border spinner-border-sm me-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                Mengambil lokasi...
                            </div>
                        </div>
                        
                        <!-- Tombol -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="btnSubmit" disabled>
                                <i class="bi bi-send"></i> Ajukan Izin
                            </button>
                            <a href="{{ route('izin.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview Image
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
    
    // Ambil Lokasi
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                
                document.getElementById('location-status').innerHTML = 
                    '<i class="bi bi-check-circle text-success"></i> Lokasi berhasil diambil';
                
                // Enable submit button
                document.getElementById('btnSubmit').disabled = false;
            },
            function(error) {
                document.getElementById('location-status').innerHTML = 
                    '<i class="bi bi-exclamation-triangle text-danger"></i> Gagal mengambil lokasi. Pastikan GPS aktif.';
                
                alert('Lokasi diperlukan untuk mengajukan izin. Pastikan GPS aktif dan izinkan akses lokasi.');
            }
        );
    } else {
        document.getElementById('location-status').innerHTML = 
            '<i class="bi bi-exclamation-triangle text-danger"></i> Browser tidak mendukung GPS';
    }
</script>
@endpush
@endsection