<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\konten;   // ✅ ini yang wajib ditambahkan

class KontenController extends Controller
{
    public function landing()
    {
        $konten = konten::all(); // ambil semua data dari tabel datakonten
        return view('landing', compact('konten'));
    }

    public function detil($id)
    {
        $datakonten = konten::findOrFail($id); // ambil berdasarkan id
        return view('detil', compact('datakonten'));
    }
}
