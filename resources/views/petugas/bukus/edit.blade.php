@extends('layouts.petugas')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')
@section('breadcrumb', 'Beranda / Manajemen Buku / Edit')

@section('topbar-actions')
    <a href="{{ route('petugas.bukus.index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="glass-card">

            <!-- Current Cover Preview -->
            <div class="d-flex align-items-center gap-3 mb-4 pb-4"
                 style="border-bottom: 1px solid rgba(255,255,255,.1);">
                <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}"
                     style="width:70px;height:95px;object-fit:cover;border-radius:10px;
                            box-shadow:0 4px 15px rgba(0,0,0,.3);">
                <div>
                    <div class="fw-bold fs-5">{{ $buku->judul }}</div>
                    <div style="color:rgba(255,255,255,.5); font-size:0.88rem;">
                        {{ $buku->penulis }} · {{ $buku->penerbit }} · {{ $buku->tahun }}
                    </div>
                </div>
            </div>

            <form action="{{ route('petugas.bukus.update', $buku) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="form-label">Judul Buku</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-book input-icon"></i>
                        <input type="text" name="judul"
                               class="form-control with-icon @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $buku->judul) }}"
                               placeholder="Masukkan judul buku (5–100 huruf)">
                    </div>
                    @error('judul')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Tahun Terbit</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-calendar3 input-icon"></i>
                            <input type="number" name="tahun"
                                   class="form-control with-icon @error('tahun') is-invalid @enderror"
                                   value="{{ old('tahun', $buku->tahun) }}"
                                   placeholder="Tahun (min. 2020)">
                        </div>
                        @error('tahun')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penulis</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-person-pen input-icon"></i>
                            <input type="text" name="penulis"
                                   class="form-control with-icon @error('penulis') is-invalid @enderror"
                                   value="{{ old('penulis', $buku->penulis) }}"
                                   placeholder="Nama penulis (3–30 huruf)">
                        </div>
                        @error('penulis')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Penerbit</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-building input-icon"></i>
                        <input type="text" name="penerbit"
                               class="form-control with-icon @error('penerbit') is-invalid @enderror"
                               value="{{ old('penerbit', $buku->penerbit) }}"
                               placeholder="Nama penerbit (3–30 huruf)">
                    </div>
                    @error('penerbit')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">
                        Ganti Cover Buku
                        <small style="color:rgba(255,255,255,.4); font-weight:400;"> (Kosongkan jika tidak ingin mengganti · JPG · 50–200kB)</small>
                    </label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-image input-icon"></i>
                        <input type="file" name="cover"
                               class="form-control with-icon @error('cover') is-invalid @enderror"
                               accept=".jpg,.jpeg">
                    </div>
                    @error('cover')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3" style="border-radius:14px; font-size:1rem;">
                    <i class="bi bi-save me-2"></i> Perbarui Data Buku
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
