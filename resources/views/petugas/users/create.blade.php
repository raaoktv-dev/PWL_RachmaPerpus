@extends('layouts.petugas')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User Baru')
@section('breadcrumb', 'Beranda / Manajemen User / Tambah')

@section('topbar-actions')
    <a href="{{ route('petugas.users.index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        <div class="glass-card">
            <form action="{{ route('petugas.users.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="name"
                               class="form-control with-icon @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Nama lengkap (3–50 karakter)">
                    </div>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email"
                               class="form-control with-icon @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com">
                    </div>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Role</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-shield input-icon"></i>
                        <select name="role" class="form-select with-icon @error('role') is-invalid @enderror">
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Role</option>
                            <option value="anggota" {{ old('role') === 'anggota' ? 'selected' : '' }}>Anggota</option>
                            <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                        </select>
                    </div>
                    @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password"
                               class="form-control with-icon @error('password') is-invalid @enderror"
                               placeholder="Password (min. 6 karakter)">
                    </div>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="password_confirmation"
                               class="form-control with-icon"
                               placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3" style="border-radius:14px;font-size:1rem;">
                    <i class="bi bi-person-check me-2"></i> Simpan Data User
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
