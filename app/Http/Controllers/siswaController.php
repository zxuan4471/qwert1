<?php

namespace App\Http\Controllers;

use App\Models\Siswa; // ✅ Wajib agar bisa pakai model Siswa
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan halaman home (hanya untuk admin yang login)
    public function home()
    {
if (session('admin_role') !== 'admin') {
    return redirect()->route('home')->with('error', 'Anda tidak punya izin!');
}


        $siswa = Siswa::all();
        return view('home', compact('siswa'));
    }

    // Menampilkan form tambah data siswa
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa baru
    public function store(Request $request)
    {
        Siswa::create($request->only('nama', 'tb', 'bb'));
        return redirect()->route('home');
    }

    // Menampilkan form edit siswa
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    // Memperbarui data siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->only('nama', 'tb', 'bb'));
        return redirect()->route('home');
    }

    // Menghapus data siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('home');
    }
}
