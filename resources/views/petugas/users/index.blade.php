@extends('layouts.petugas')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('breadcrumb', 'Beranda / Manajemen User')

@section('topbar-actions')
    <a href="{{ route('petugas.users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus"></i> Tambah User
    </a>
@endsection

@section('content')
<div class="glass-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Bergabung</th>
                    <th class="text-center" style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="color:rgba(255,255,255,.4)">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;
                                        background:{{ $user->role === 'petugas' ? 'linear-gradient(135deg,#ff416c,#ff4b2b)' : 'linear-gradient(135deg,#4776e6,#8e54e9)' }};
                                        display:flex;align-items:center;justify-content:center;
                                        font-weight:700;font-size:.85rem;flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="fw-semibold">{{ $user->name }}</span>
                            @if($user->id === auth()->id())
                                <span style="font-size:.7rem;background:rgba(255,255,255,.1);
                                             padding:2px 8px;border-radius:20px;color:rgba(255,255,255,.5);">Anda</span>
                            @endif
                        </div>
                    </td>
                    <td style="color:rgba(255,255,255,.7)">{{ $user->email }}</td>
                    <td class="text-center">
                        @if($user->role === 'petugas')
                            <span class="badge" style="background:rgba(255,65,108,.2);color:#ff8a8a;
                                                       border-radius:20px;padding:4px 12px;">
                                <i class="bi bi-shield-check me-1"></i>Petugas
                            </span>
                        @else
                            <span class="badge" style="background:rgba(71,118,230,.2);color:#90b4ff;
                                                       border-radius:20px;padding:4px 12px;">
                                <i class="bi bi-person me-1"></i>Anggota
                            </span>
                        @endif
                    </td>
                    <td class="text-center" style="color:rgba(255,255,255,.5);font-size:.85rem;">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('petugas.users.edit', $user) }}"
                               class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('petugas.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @else
                            <button class="btn btn-outline-danger btn-sm" disabled title="Tidak bisa hapus diri sendiri">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="text-center py-5" style="color:rgba(255,255,255,.4);">
                            <i class="bi bi-people" style="font-size:3rem;"></i>
                            <p class="mt-3 mb-2">Belum ada data user.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
