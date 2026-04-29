@extends('layouts.app')

@section('content')
<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-light border-opacity-25">
        <h2 class="mb-0 fw-bold"><i class="bi bi-collection-fill me-2"></i>Koleksi Buku</h2>
        <a href="{{ route('bukus.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col" class="text-center" style="width: 100px;">Cover</th>
                    <th scope="col">Judul Buku</th>
                    <th scope="col" class="text-center">Tahun</th>
                    <th scope="col">Penulis</th>
                    <th scope="col">Penerbit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $buku)
                    <tr>
                        <td class="text-center">
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="cover-img-table" width="60" height="85">
                        </td>
                        <td class="fw-medium fs-5">{{ $buku->judul }}</td>
                        <td class="text-center"><span class="badge bg-light text-dark">{{ $buku->tahun }}</span></td>
                        <td><i class="bi bi-person me-1 text-white-50"></i> {{ $buku->penulis }}</td>
                        <td><i class="bi bi-building me-1 text-white-50"></i> {{ $buku->penerbit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center text-white-50">
                                <i class="bi bi-journal-x" style="font-size: 3rem;"></i>
                                <p class="mt-3 fs-5">Belum ada koleksi buku.</p>
                                <a href="{{ route('bukus.create') }}" class="btn btn-outline-light mt-2">Mulai Tambah Buku</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
