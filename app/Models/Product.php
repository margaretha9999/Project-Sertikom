<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'nama_barang',
        'stok',
        'stok_minimum',
        'satuan',
        'harga_jual',
        'harga_beli',
        'berat_ukuran',
        'lokasi_simpan',
        'foto',
        'deskripsi'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
