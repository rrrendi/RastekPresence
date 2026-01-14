@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-gear text-primary"></i>
                        Pengaturan Aplikasi
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengaturan.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Informasi Perusahaan -->
                        <h6 class="mb-3 text-primary">
                            <i class="bi bi-building"></i>
                            Informasi Perusahaan
                        </h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="nama_perusahaan" 
                                   class="form-control @error('nama_perusahaan') is-invalid @enderror" 
                                   value="{{ old('nama_perusahaan', $pengaturan->nama_perusahaan) }}"
                                   required>
                            @error('nama_perusahaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Alamat Perusahaan</label>
                            <textarea name="alamat_perusahaan" 
                                      class="form-control @error('alamat_perusahaan') is-invalid @enderror" 
                                      rows="3">{{ old('alamat_perusahaan', $pengaturan->alamat_perusahaan) }}</textarea>
                            @error('alamat_perusahaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Lokasi Kantor -->
                        <h6 class="mb-3 text-primary">
                            <i class="bi bi-geo-alt"></i>
                            Lokasi Kantor
                        </h6>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <small>
                                Klik tombol "Ambil Lokasi Saat Ini" untuk menggunakan lokasi Anda saat ini, 
                                atau masukkan koordinat secara manual.
                            </small>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Latitude <span class="text-danger">*</span></label>
                                <input type="number" 
                                       step="0.00000001"
                                       name="latitude_kantor" 
                                       id="latitude_kantor"
                                       class="form-control @error('latitude_kantor') is-invalid @enderror" 
                                       value="{{ old('latitude_kantor', $pengaturan->latitude_kantor) }}"
                                       required>
                                @error('latitude_kantor')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Longitude <span class="text-danger">*</span></label>
                                <input type="number" 
                                       step="0.00000001"
                                       name="longitude_kantor" 
                                       id="longitude_kantor"
                                       class="form-control @error('longitude_kantor') is-invalid @enderror" 
                                       value="{{ old('longitude_kantor', $pengaturan->longitude_kantor) }}"
                                       required>
                                @error('longitude_kantor')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary" onclick="ambilLokasiSekarang()">
                                <i class="bi bi-crosshair"></i> Ambil Lokasi Saat Ini
                            </button>
                            <div id="location-status" class="mt-2 small text-muted"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Radius Presensi (meter) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="radius_presensi" 
                                   class="form-control @error('radius_presensi') is-invalid @enderror" 
                                   value="{{ old('radius_presensi', $pengaturan->radius_presensi) }}"
                                   min="10"
                                   max="1000"
                                   required>
                            @error('radius_presensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Jarak maksimal pegawai dari kantor untuk dapat melakukan presensi (10-1000 meter)
                            </small>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Jam Kerja -->
                        <h6 class="mb-3 text-primary">
                            <i class="bi bi-clock"></i>
                            Jam Kerja
                        </h6>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Jam Masuk <span class="text-danger">*</span></label>
                                <input type="time" 
                                       name="jam_masuk" 
                                       class="form-control @error('jam_masuk') is-invalid @enderror" 
                                       value="{{ old('jam_masuk', substr($pengaturan->jam_masuk, 0, 5)) }}"
                                       required>
                                @error('jam_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Jam Keluar <span class="text-danger">*</span></label>
                                <input type="time" 
                                       name="jam_keluar" 
                                       class="form-control @error('jam_keluar') is-invalid @enderror" 
                                       value="{{ old('jam_keluar', substr($pengaturan->jam_keluar, 0, 5)) }}"
                                       required>
                                @error('jam_keluar')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Toleransi Keterlambatan (menit) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="toleransi_keterlambatan" 
                                   class="form-control @error('toleransi_keterlambatan') is-invalid @enderror" 
                                   value="{{ old('toleransi_keterlambatan', $pengaturan->toleransi_keterlambatan) }}"
                                   min="0"
                                   max="60"
                                   required>
                            @error('toleransi_keterlambatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Waktu toleransi setelah jam masuk (0-60 menit)
                            </small>
                        </div>
                        
                        <!-- Tombol -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Pengaturan
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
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
    function ambilLokasiSekarang() {
        const statusDiv = document.getElementById('location-status');
        
        if (!navigator.geolocation) {
            statusDiv.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> Browser tidak mendukung GPS</span>';
            return;
        }
        
        statusDiv.innerHTML = '<span class="text-info"><i class="bi bi-arrow-repeat"></i> Mengambil lokasi...</span>';
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                document.getElementById('latitude_kantor').value = position.coords.latitude;
                document.getElementById('longitude_kantor').value = position.coords.longitude;
                
                statusDiv.innerHTML = '<span class="text-success"><i class="bi bi-check-circle"></i> Lokasi berhasil diambil!</span>';
            },
            function(error) {
                statusDiv.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> Gagal mengambil lokasi. Pastikan GPS aktif.</span>';
            }
        );
    }
</script>
@endpush
@endsection