@extends('layouts.petugas')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('breadcrumb', 'Beranda / Manajemen User / Edit')

@section('topbar-actions')
    <a href="{{ route('petugas.users.index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        <div class="glass-card">

            <!-- User Header -->
            <div class="d-flex align-items-center gap-3 mb-4 pb-4"
                 style="border-bottom:1px solid rgba(255,255,255,.1);">
                <div style="width:48px;height:48px;border-radius:50%;flex-shrink:0;
                            background:{{ $user->role === 'petugas' ? 'linear-gradient(135deg,#ff416c,#ff4b2b)' : 'linear-gradient(135deg,#4776e6,#8e54e9)' }};
                            display:flex;align-items:center;justify-content:center;
                            font-weight:700;font-size:1.2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-bold">{{ $user->name }}</div>
                    <div style="font-size:.82rem;color:rgba(255,255,255,.5);">{{ $user->email }}</div>
                </div>
            </div>

            <form action="{{ route('petugas.users.update', $user) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="name"
                               class="form-control with-icon @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Nama lengkap">
                    </div>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email"
                               class="form-control with-icon @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               placeholder="nama@email.com">
                    </div>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Role</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-shield input-icon"></i>
                        <select name="role" class="form-select with-icon @error('role') is-invalid @enderror">
                            <option value="anggota" {{ old('role', $user->role) === 'anggota' ? 'selected' : '' }}>Anggota</option>
                            <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                        </select>
                    </div>
                    @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Password Baru
                        <small style="color:rgba(255,255,255,.4);font-weight:400;"> (Kosongkan jika tidak ingin mengubah)</small>
                    </label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password"
                               class="form-control with-icon @error('password') is-invalid @enderror"
                               placeholder="Password baru (min. 6 karakter)">
                    </div>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="password_confirmation"
                               class="form-control with-icon"
                               placeholder="Ulangi password baru">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3" style="border-radius:14px;font-size:1rem;">
                    <i class="bi bi-save me-2"></i> Perbarui Data User
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
