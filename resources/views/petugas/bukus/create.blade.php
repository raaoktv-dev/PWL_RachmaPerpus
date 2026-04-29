@extends('layouts.petugas')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku Baru')
@section('breadcrumb', 'Beranda / Manajemen Buku / Tambah')

@section('topbar-actions')
    <a href="{{ route('petugas.bukus.index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="glass-card">
            <form action="{{ route('petugas.bukus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Judul Buku</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-book input-icon"></i>
                        <input type="text" id="title" name="judul"
                               class="form-control with-icon @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Masukkan judul buku (5–100 huruf)">
                               <small id="titleError" class="text-danger"></small>
                    </div>
                    @error('judul')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Tahun Terbit</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-calendar3 input-icon"></i>
                            <input type="number" id="year" name="tahun"
                                   class="form-control with-icon @error('tahun') is-invalid @enderror"
                                   value="{{ old('tahun') }}"
                                   placeholder="Tahun (min. 2020)">
                            <small id="yearError" class="text-danger"></small>
                        </div>
                        @error('tahun')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penulis</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-person-pen input-icon"></i>
                            <input type="text" id="author" name="penulis"
                                   class="form-control with-icon @error('penulis') is-invalid @enderror"
                                   value="{{ old('penulis') }}"
                                   placeholder="Nama penulis (3–30 huruf)">
                            <small id="authorError" class="text-danger"></small>
                        </div>
                        @error('penulis')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Penerbit</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-building input-icon"></i>
                        <input type="text" id="publisher" name="penerbit"
                               class="form-control with-icon @error('penerbit') is-invalid @enderror"
                               value="{{ old('penerbit') }}"
                               placeholder="Nama penerbit (3–30 huruf)">
                        <small id="publisherError" class="text-danger"></small>
                    </div>
                    @error('penerbit')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">
                        Cover Buku
                        <small style="color:rgba(255,255,255,.4); font-weight:400;"> (JPG only · 50–200kB)</small>
                    </label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-image input-icon"></i>
                        <input type="file" name="cover"
                               class="form-control with-icon @error('cover') is-invalid @enderror"
                               accept=".jpg,.jpeg">
                    </div>
                    @error('cover')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-3" style="border-radius:14px; font-size:1rem;">
                    <i class="bi bi-save me-2"></i> Simpan Data Buku
                </button>
            </form>
        </div>
    </div>
</div>
<script>
const submitBtn = document.getElementById('submitBtn');

// semua input
const fields = {
    title: {
        el: document.getElementById('title'),
        error: document.getElementById('titleError'),
        validate: (v) => v.length >= 5 && v.length <= 100,
        message: "Silahkan masukan 5 s.d 100 huruf untuk input Judul Buku"
    },
    author: {
        el: document.getElementById('author'),
        error: document.getElementById('authorError'),
        validate: (v) => v.length >= 3 && v.length <= 30,
        message: "Penulis harus 3 - 30 huruf"
    },
    publisher: {
        el: document.getElementById('publisher'),
        error: document.getElementById('publisherError'),
        validate: (v) => v.length >= 3 && v.length <= 30,
        message: "Penerbit harus 3 - 30 huruf"
    },
    year: {
        el: document.getElementById('year'),
        error: document.getElementById('yearError'),
        validate: (v) => v >= 2020 && v <= new Date().getFullYear(),
        message: "Tahun harus antara 2020 s.d sekarang"
    }
};

// cek semua field
function checkForm() {
    let isValid = true;

    Object.values(fields).forEach(field => {
        const value = field.el.value.trim();

        if (!field.validate(value)) {
            field.error.innerText = field.message;
            isValid = false;
        } else {
            field.error.innerText = "";
        }
    });

    toggleButton(isValid);
}

// tombol
function toggleButton(valid) {
    if (valid) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('btn-danger');
        submitBtn.classList.add('btn-primary');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.remove('btn-primary');
        submitBtn.classList.add('btn-danger');
    }
}

// event listener semua field
Object.values(fields).forEach(field => {
    field.el.addEventListener('input', checkForm);
});

// disable awal
toggleButton(false);
</script>
@endsection
