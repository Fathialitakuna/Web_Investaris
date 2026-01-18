<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BarangExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Barang::with('kategori')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Barang',
            'Kategori',
            'Deskripsi',
            'Harga (Rp)',
            'Stok',
            'Tanggal Masuk',
        ];
    }

    public function map($barang): array
    {
        return [
            $barang->id_barang,
            $barang->nama_barang,
            $barang->kategori ? $barang->kategori->nama_kategori : '-',
            $barang->deskripsi_barang,
            $barang->harga_barang,
            $barang->stok_barang,
            $barang->tanggal_barang ? $barang->tanggal_barang->format('Y-m-d') : '-',
        ];
    }
}