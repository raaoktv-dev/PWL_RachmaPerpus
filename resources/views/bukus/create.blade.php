@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light border-opacity-25">
                <h3 class="mb-0 fw-bold"><i class="bi bi-journal-plus me-2"></i>Tambah Buku Baru</h3>
                <a href="{{ route('bukus.index') }}" class="btn btn-outline-light btn-sm px-3">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <form action="{{ route('bukus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label">Judul Buku</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-book"></i></span>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Masukkan Judul (5-100 huruf)">
                    </div>
                    @error('judul')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Tahun Terbit</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun') }}" placeholder="Tahun (min 2020)">
                        </div>
                        @error('tahun')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Penulis</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-pen"></i></span>
                            <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror" value="{{ old('penulis') }}" placeholder="Nama Penulis (3-30 huruf)">
                        </div>
                        @error('penulis')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Penerbit</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <input type="text" name="penerbit" class="form-control @error('penerbit') is-invalid @enderror" value="{{ old('penerbit') }}" placeholder="Nama Penerbit (3-30 huruf)">
                    </div>
                    @error('penerbit')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">Cover Buku <small class="text-white-50">(JPG only, 50-200kB)</small></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-image"></i></span>
                        <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror" accept=".jpg,.jpeg">
                    </div>
                    @error('cover')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" id="simpan-buku" class="btn btn-primary w-100 py-3 fs-5">
                    <i class="bi bi-save me-2"></i> Simpan Data Buku
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
