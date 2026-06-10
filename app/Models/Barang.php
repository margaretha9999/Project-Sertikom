<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'nama_barang',
        'stok',
        'stok_minimum',
        'satuan',
        'harga_beli',
        'harga_jual',
        'berat',
        'lokasi_simpan',
        'deskripsi',
    ];

    public function kategori()
    {
        return $this->belongsTo(
            Kategori::class,
            'category_id'
        );
    }
}