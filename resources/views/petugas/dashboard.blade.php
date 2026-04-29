@extends('layouts.petugas')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Beranda / Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat: Total Buku -->
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(255,65,108,0.2); color: #ff8a8a;">
                <i class="bi bi-book-fill"></i>
            </div>
            <div class="stat-value">{{ $totalBuku }}</div>
            <div class="stat-label">Total Koleksi Buku</div>
        </div>
    </div>
    <!-- Stat: Total Anggota -->
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(71,118,230,0.2); color: #90b4ff;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-value">{{ $totalAnggota }}</div>
            <div class="stat-label">Jumlah Pengunjung / Anggota</div>
        </div>
    </div>
    <!-- Stat: Total Petugas -->
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(142,84,233,0.2); color: #c084fc;">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="stat-value">{{ $totalPetugas }}</div>
            <div class="stat-label">Jumlah Petugas</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="glass-card h-100 d-flex flex-column" style="gap:1rem;">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span style="font-size:1.3rem;">📚</span>
                <h5 class="mb-0 fw-bold">Manajemen Buku</h5>
            </div>
            <p style="color:rgba(255,255,255,.55); font-size:0.9rem; margin:0;">
                Tambah, edit, atau hapus data koleksi buku perpustakaan.
            </p>
            <div class="d-flex gap-2 mt-auto">
                <a href="{{ route('petugas.bukus.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-list-ul"></i> Lihat Semua
                </a>
                <a href="{{ route('petugas.bukus.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Buku
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="glass-card h-100 d-flex flex-column" style="gap:1rem;">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span style="font-size:1.3rem;">👥</span>
                <h5 class="mb-0 fw-bold">Manajemen User</h5>
            </div>
            <p style="color:rgba(255,255,255,.55); font-size:0.9rem; margin:0;">
                Kelola akun petugas dan anggota perpustakaan.
            </p>
            <div class="d-flex gap-2 mt-auto">
                <a href="{{ route('petugas.users.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-people"></i> Lihat Semua
                </a>
                <a href="{{ route('petugas.users.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus"></i> Tambah User
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Buku Terbaru -->
<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom: 1px solid rgba(255,255,255,.1);">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2" style="color:#ff8a8a;"></i>Buku Terbaru</h5>
        <a href="{{ route('petugas.bukus.index') }}" class="btn btn-outline-light btn-sm">Lihat Semua</a>
    </div>
    @if($bukuTerbaru->isEmpty())
        <div class="text-center py-4" style="color:rgba(255,255,255,.4);">
            <i class="bi bi-journal-x" style="font-size:2.5rem;"></i>
            <p class="mt-2 mb-0">Belum ada koleksi buku.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:70px;">Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th class="text-center">Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukuTerbaru as $buku)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}"
                                 class="cover-img-table" width="50" height="70">
                        </td>
                        <td class="fw-semibold">{{ $buku->judul }}</td>
                        <td style="color:rgba(255,255,255,.7)">{{ $buku->penulis }}</td>
                        <td style="color:rgba(255,255,255,.7)">{{ $buku->penerbit }}</td>
                        <td class="text-center">
                            <span class="badge" style="background:rgba(255,65,108,.2);color:#ff8a8a;">{{ $buku->tahun }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
