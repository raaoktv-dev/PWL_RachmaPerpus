<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Buku;

class PetugasController extends Controller
{
    /* ─── Dashboard ─────────────────────────────────── */
    public function dashboard()
    {
        $totalBuku    = Buku::count();
        $totalAnggota = User::where('role', 'anggota')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $bukuTerbaru  = Buku::latest()->take(5)->get();

        return view('petugas.dashboard', compact(
            'totalBuku', 'totalAnggota', 'totalPetugas', 'bukuTerbaru'
        ));
    }

    /* ─── User CRUD ──────────────────────────────────── */
    public function indexUser()
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('petugas.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('petugas.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|min:3|max:50',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:petugas,anggota',
        ], [
            'name.min'          => 'Nama minimal 3 karakter.',
            'name.max'          => 'Nama maksimal 50 karakter.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('petugas.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('petugas.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:petugas,anggota',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.min'          => 'Nama minimal 3 karakter.',
            'email.unique'      => 'Email sudah digunakan pengguna lain.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('petugas.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('petugas.users.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('petugas.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
