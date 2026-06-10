<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // SEARCH
        if ($request->filled('search')) {

            $query->where(
                'nama_barang',
                'like',
                '%' . $request->search . '%'
            );
        }

        // FILTER KATEGORI
        if ($request->filled('kategori')) {

            $query->where(
                'category_id',
                $request->kategori
            );
        }

        $barangs = $query->paginate(10);

        $totalBarang = Barang::count();

        $totalKategori = Kategori::count();

        $stokMenipis = Barang::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )
        ->where('stok', '>', 0)
        ->count();

        $stokHabis = Barang::where(
            'stok',
            0
        )->count();

        $kategoris = Kategori::all();

        return view(
            'dashboard',
            compact(
                'barangs',
                'totalBarang',
                'totalKategori',
                'stokMenipis',
                'stokHabis',
                'kategoris'
            )
        );
    }
}