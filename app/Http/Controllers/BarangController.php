<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Exports\BarangExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua kategori untuk dropdown filter di view
        $kategoris = Kategori::all();

        // Mulai query dengan eager loading relasi kategori
        $query = Barang::with('kategori');

        // Filter berdasarkan kategori jika dipilih
        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        // Filter berdasarkan bulan (format: YYYY-MM)
        if ($request->filled('bulan')) {
            $tahun = substr($request->bulan, 0, 4);
            $bulan = substr($request->bulan, 5, 2);
            $query->whereYear('tanggal_barang', $tahun)
                ->whereMonth('tanggal_barang', $bulan);
        }

        // Eksekusi query
        $barangList = $query->get();

        // Kirim data ke view
        return view('barang.list', compact('barangList', 'kategoris'));
    }//menambahkan fungsi create dan store

    public function create()
    {
        // Ambil semua kategori buat dropdown
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'deskripsi_barang' => 'required|string',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'harga_barang' => 'required|numeric|min:0',
            'stok_barang' => 'required|integer|min:0',
            'tanggal_barang' => 'required|date',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid.',
            'harga_barang.numeric' => 'Harga harus berupa angka.',
            'stok_barang.integer' => 'Stok harus berupa angka bulat.',
            'stok_barang.min' => 'Stok tidak boleh negatif.',
        ]);

        Barang::create($data);

        return redirect()->route('barang.list')
            ->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!ctype_digit((string) $id)) {
            return redirect()->route('barang.list')
                ->withErrors(['error' => 'ID tidak valid.']);
        }

        $barang = Barang::findOrFail($id);
        if (!$barang) {
            return redirect()->route('barang.list')
                ->withErrors(['error' => 'Barang tidak ditemukan.']);
        }

        $kategoris = Kategori::all();

        return view('barang.form_edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        if (!$barang) {
            return redirect()->back()
                ->withErrors(['error' => 'Barang tidak ditemukan.']);
        }

        $data = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'deskripsi_barang' => 'required|string',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'harga_barang' => 'required|numeric|min:0',
            'stok_barang' => 'required|integer|min:0',
            'tanggal_barang' => 'required|date',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid.',
            'harga_barang.numeric' => 'Harga harus berupa angka.',
            'stok_barang.integer' => 'Stok harus berupa angka bulat.',
            'stok_barang.min' => 'Stok tidak boleh negatif.',
        ]);

        $barang->update($data);

        return redirect()->route('barang.list')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Barang::destroy($id);

        return redirect()->route('barang.list')
            ->with('success', 'Barang berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new BarangExport, 'daftar-barang.xlsx');
    }

    public function exportPdf()
    {
        $barangList = Barang::with('kategori')->get();
        $pdf = Pdf::loadView('barang.pdf', compact('barangList'));
        return $pdf->download('daftar-barang.pdf');
    }
}
