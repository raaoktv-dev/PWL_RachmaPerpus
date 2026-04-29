@extends('layouts.petugas')

@section('title', 'Manajemen Buku')
@section('page-title', 'Manajemen Buku')
@section('breadcrumb', 'Beranda / Manajemen Buku')

@section('topbar-actions')
    <a href="{{ route('petugas.bukus.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </a>
@endsection

@section('content')
<div class="glass-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:70px;" class="text-center">Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th class="text-center">Tahun</th>
                    <th class="text-center" style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $buku)
                <tr>
                    <td class="text-center">
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}"
                             class="cover-img-table" width="50" height="70">
                    </td>
                    <td class="fw-semibold">{{ $buku->judul }}</td>
                    <td style="color:rgba(255,255,255,.75)">
                        <i class="bi bi-person me-1" style="color:rgba(255,255,255,.35)"></i>{{ $buku->penulis }}
                    </td>
                    <td style="color:rgba(255,255,255,.75)">
                        <i class="bi bi-building me-1" style="color:rgba(255,255,255,.35)"></i>{{ $buku->penerbit }}
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background:rgba(255,65,108,.2);color:#ff8a8a;border-radius:20px;padding:4px 12px;">
                            {{ $buku->tahun }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('petugas.bukus.edit', $buku) }}"
                               class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('petugas.bukus.destroy', $buku) }}" method="POST"
                                  onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="text-center py-5" style="color:rgba(255,255,255,.4);">
                            <i class="bi bi-journal-x" style="font-size:3rem;"></i>
                            <p class="mt-3 mb-2 fs-5">Belum ada koleksi buku.</p>
                            <a href="{{ route('petugas.bukus.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg"></i> Tambah Buku Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
