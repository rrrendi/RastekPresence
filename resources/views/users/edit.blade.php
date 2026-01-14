@extends('layouts.app')

@section('title', 'Edit Akun Pegawai')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil text-primary"></i>
                        Form Edit Akun Pegawai
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Foto Profil Saat Ini -->
                        <div class="text-center mb-4">
                            <img src="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama) }}"
                                class="rounded-circle mb-2"
                                width="120"
                                height="120"
                                id="currentPhoto">
                            <p class="text-muted mb-0">Foto Profil Saat Ini</p>
                        </div>

                        <!-- Informasi Pribadi -->
                        <h6 class="mb-3 text-primary">
                            <i class="bi bi-person"></i>
                            Informasi Pribadi
                        </h6>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text"
                                    name="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ old('nama', $user->nama) }}"
                                    required>
                                @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}"
                                    required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Password Baru</label>
                                <input type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Kosongkan jika tidak ingin mengubah password">
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text"
                                    name="nomor_telepon"
                                    class="form-control @error('nomor_telepon') is-invalid @enderror"
                                    value="{{ old('nomor_telepon', $user->nomor_telepon) }}">
                                @error('nomor_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Informasi Pekerjaan -->
                        <h6 class="mb-3 text-primary">
                            <i class="bi bi-briefcase"></i>
                            Informasi Pekerjaan
                        </h6>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Jabatan</label>
                                <input type="text"
                                    name="jabatan"
                                    class="form-control @error('jabatan') is-invalid @enderror"
                                    value="{{ old('jabatan', $user->jabatan) }}">
                                @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Divisi</label>
                                <input type="text"
                                    name="divisi"
                                    class="form-control @error('divisi') is-invalid @enderror"
                                    value="{{ old('divisi', $user->divisi) }}">
                                @error('divisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Akun <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="aktif" {{ old('status', $user->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $user->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Akun dengan status nonaktif tidak dapat login ke sistem</small>
                        </div>

                        <hr class="my-4">

                        <!-- Foto Profil -->
                        <h6 class="mb-3 text-primary">
                            <i class="bi bi-image"></i>
                            Ubah Foto Profil
                        </h6>

                        <div class="mb-3">
                            <label class="form-label">Upload Foto Profil Baru</label>
                            <input type="file"
                                name="foto_profil"
                                class="form-control @error('foto_profil') is-invalid @enderror"
                                accept="image/*"
                                onchange="previewImage(event)">
                            @error('foto_profil')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>

                            <!-- Preview Image -->
                            <div class="mt-3" id="imagePreview" style="display: none;">
                                <p class="text-muted mb-2">Preview Foto Baru:</p>
                                <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Akun
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card Info Akun -->
            <div class="card mt-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="bi bi-info-circle text-info"></i>
                        Informasi Akun
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">Tanggal Dibuat</small>
                            <div>{{ $user->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">Terakhir Diupdate</small>
                            <div>{{ $user->updated_at->format('d M Y H:i') }}</div>
                        </div>
                    </div>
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
</script>
@endpush
@endsection