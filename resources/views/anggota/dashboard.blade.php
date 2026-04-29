@extends('layouts.anggota')

@section('title', 'Koleksi Buku')

@section('content')
<!-- Header -->
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center
            justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size:1.8rem;">
            <i class="bi bi-collection-fill me-2" style="color:#90b4ff;"></i>Koleksi Buku
        </h1>
        <p style="color:rgba(255,255,255,.5);margin:0;font-size:.9rem;">
            Selamat datang, <strong style="color:rgba(255,255,255,.8);">{{ auth()->user()->name }}</strong>!
            Temukan buku favoritmu di sini.
        </p>
    </div>
    <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);
                border-radius:12px;padding:.5rem 1rem;font-size:.85rem;color:rgba(255,255,255,.6);
                white-space:nowrap;">
        <i class="bi bi-book me-1"></i> {{ $bukus->count() }} koleksi tersedia
    </div>
</div>

@if($bukus->isEmpty())
    <!-- Empty State -->
    <div class="glass-card text-center py-5">
        <i class="bi bi-journal-x" style="font-size:4rem;color:rgba(255,255,255,.2);display:block;margin-bottom:1rem;"></i>
        <h5 style="color:rgba(255,255,255,.5);">Belum ada koleksi buku</h5>
        <p style="color:rgba(255,255,255,.3);font-size:.9rem;">Koleksi buku akan muncul di sini setelah petugas menambahkannya.</p>
    </div>
@else
    <!-- Book Grid -->
    <div class="row g-4">
        @foreach($bukus as $buku)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="book-card">
                {{-- Cover --}}
                @if($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}"
                         alt="{{ $buku->judul }}"
                         class="book-cover">
                @else
                    <div class="book-cover-placeholder">
                        <i class="bi bi-book"></i>
                    </div>
                @endif

                <div class="book-body">
                    <div class="book-title">{{ $buku->judul }}</div>

                    <div class="book-meta">
                        <i class="bi bi-person" style="font-size:.8rem;"></i>
                        <span>{{ $buku->penulis }}</span>
                    </div>
                    <div class="book-meta">
                        <i class="bi bi-building" style="font-size:.8rem;"></i>
                        <span>{{ $buku->penerbit }}</span>
                    </div>
                    <div class="mt-2">
                        <span class="book-year">{{ $buku->tahun }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
