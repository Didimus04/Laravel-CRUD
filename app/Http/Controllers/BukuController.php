<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class BukuController extends Controller
{
    // 1. Menampilkan halaman utama daftar buku
    public function index(): View
    {
        $buku = Buku::latest()->paginate(5);
        return view('buku.index', compact('buku'));
    }

    // 2. Menampilkan form tambah buku
    public function create(): View
    {
        return view('buku.create');
    }

    // 3. Memproses penyimpanan data
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul'     => 'required|min:3',
            'deskripsi' => 'required|min:10'
        ]);

        Buku::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('buku.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    // 4. Menampilkan form edit
    public function edit($id): View
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    // 5. Memproses pembaruan data
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'judul'     => 'required|min:3',
            'deskripsi' => 'required|min:10'
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    // 6. FITUR TUGAS: Memproses penghapusan data
    public function destroy($id): RedirectResponse
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
