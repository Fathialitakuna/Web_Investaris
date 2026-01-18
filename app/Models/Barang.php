<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Barang extends Model
{
    protected $table = 'tb_barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'deskripsi_barang',
        'id_kategori',     // ✅ INI YANG BENAR
        'harga_barang',
        'stok_barang',
        'tanggal_barang' // NEW
    ];

    protected $casts = [
        'tanggal_barang' => 'date',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public $timestamps = true;
}