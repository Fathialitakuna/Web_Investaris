<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan semua kategori
     */
    public function index()
    {
        $kategoriList = Kategori::all();
        return view('kategori.list', compact('kategoriList'));
    }

    /**
     * Tampilkan form tambah kategori
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:50',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
        ]);

        Kategori::create($data);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit kategori
     */
    public function edit($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return redirect()->route('kategori.index')
                ->withErrors(['error' => 'Kategori tidak ditemukan']);
        }

        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return redirect()->back()
                ->withErrors(['error' => 'Kategori tidak ditemukan']);
        }

        $data = $request->validate([
            'nama_kategori' => 'required|string|max:50',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
        ]);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Hapus kategori
     */
    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return redirect()->back()
                ->withErrors(['error' => 'Kategori tidak ditemukan']);
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}