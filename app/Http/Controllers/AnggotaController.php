<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class AnggotaController extends Controller
{
    public function dashboard()
    {
        $bukus = Buku::latest()->get();
        return view('anggota.dashboard', compact('bukus'));
    }
}
