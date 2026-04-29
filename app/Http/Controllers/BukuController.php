<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:petugas']);
    }

    public function index()
    {
        $bukus = Buku::latest()->get();
        return view('petugas.bukus.index', compact('bukus'));
    }

    public function create()
    {
        return view('petugas.bukus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|min:5|max:100',
            'tahun'   => 'required|integer|min:2020|max:' . date('Y'),
            'penulis' => 'required|string|min:3|max:30',
            'penerbit'=> 'required|string|min:3|max:30',
            'cover'   => 'required|file|mimes:jpg,jpeg|min:50|max:200',
        ], [
            'judul.min'     => 'Judul Buku minimal 5 huruf.',
            'judul.max'     => 'Judul Buku maksimal 100 huruf.',
            'tahun.min'     => 'Tahun minimal 2020.',
            'tahun.max'     => 'Tahun maksimal ' . date('Y') . '.',
            'penulis.min'   => 'Penulis minimal 3 huruf.',
            'penulis.max'   => 'Penulis maksimal 30 huruf.',
            'penerbit.min'  => 'Penerbit minimal 3 huruf.',
            'penerbit.max'  => 'Penerbit maksimal 30 huruf.',
            'cover.mimes'   => 'Cover Buku hanya boleh berformat JPG.',
            'cover.min'     => 'Ukuran Cover Buku minimal 50kB.',
            'cover.max'     => 'Ukuran Cover Buku maksimal 200kB.',
        ]);

        $coverPath = $request->file('cover')->store('covers', 'public');

        Buku::create([
            'judul'   => $request->judul,
            'tahun'   => $request->tahun,
            'penulis' => $request->penulis,
            'penerbit'=> $request->penerbit,
            'cover'   => $coverPath,
        ]);

        return redirect()->route('petugas.bukus.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('petugas.bukus.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul'   => 'required|string|min:5|max:100',
            'tahun'   => 'required|integer|min:2020|max:' . date('Y'),
            'penulis' => 'required|string|min:3|max:30',
            'penerbit'=> 'required|string|min:3|max:30',
            'cover'   => 'nullable|file|mimes:jpg,jpeg|min:50|max:200',
        ], [
            'judul.min'    => 'Judul Buku minimal 5 huruf.',
            'judul.max'    => 'Judul Buku maksimal 100 huruf.',
            'tahun.min'    => 'Tahun minimal 2020.',
            'tahun.max'    => 'Tahun maksimal ' . date('Y') . '.',
            'penulis.min'  => 'Penulis minimal 3 huruf.',
            'penulis.max'  => 'Penulis maksimal 30 huruf.',
            'penerbit.min' => 'Penerbit minimal 3 huruf.',
            'penerbit.max' => 'Penerbit maksimal 30 huruf.',
            'cover.mimes'  => 'Cover Buku hanya boleh berformat JPG.',
            'cover.min'    => 'Ukuran Cover Buku minimal 50kB.',
            'cover.max'    => 'Ukuran Cover Buku maksimal 200kB.',
        ]);

        $data = [
            'judul'   => $request->judul,
            'tahun'   => $request->tahun,
            'penulis' => $request->penulis,
            'penerbit'=> $request->penerbit,
        ];

        if ($request->hasFile('cover')) {
            // Hapus cover lama
            Storage::disk('public')->delete($buku->cover);
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect()->route('petugas.bukus.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        Storage::disk('public')->delete($buku->cover);
        $buku->delete();

        return redirect()->route('petugas.bukus.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
