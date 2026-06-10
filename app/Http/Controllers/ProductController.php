<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where(
                'nama_barang',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('category')) {
            $query->where(
                'category_id',
                $request->category
            );
        }

        $products = $query
            ->latest()
            ->paginate(5);

        $categories = Category::all();

        $totalBarang = Product::count();

        $totalKategori = Category::count();

        $stokMenipis = Product::where('stok', '>', 0)->where('stok', '<', 20)->count();

        $stokHabis = Product::where(
            'stok',
            0
        )->count();

        return view(
            'products.index',
            compact(
                'products',
                'categories',
                'totalBarang',
                'totalKategori',
                'stokMenipis',
                'stokHabis'
            )
        );
    }

    public function create()
    {
        $categories = Category::all();

        return view(
            'products.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'nama_barang'   => 'required|max:255',
            'category_id'   => 'required|exists:categories,id',
            'satuan'        => 'required',
            'stok'          => 'required|integer|min:0',

            'stok_minimum'  => 'nullable|integer|min:0',
            'harga_jual'    => 'nullable|numeric|min:0',
            'harga_beli'    => 'nullable|numeric|min:0',
            'berat_ukuran'  => 'nullable|max:255',
            'lokasi_simpan' => 'nullable|max:255',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'     => 'nullable'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request
                ->file('foto')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Barang berhasil ditambahkan'
            );
    }

    public function show(Product $product)
    {
        $product->load('category');

        return view(
            'products.show',
            compact('product')
        );
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }

    public function update(Request $request, Product $product)
    {

        $validated = $request->validate([

            'nama_barang'   => 'required|max:255',
            'category_id'   => 'required|exists:categories,id',
            'satuan'        => 'required',
            'stok'          => 'required|integer|min:0',


            'stok_minimum'  => 'nullable|integer|min:0',
            'harga_jual'    => 'nullable|numeric|min:0',
            'harga_beli'    => 'nullable|numeric|min:0',
            'berat_ukuran'  => 'nullable|max:255',
            'lokasi_simpan' => 'nullable|max:255',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'     => 'nullable'
        ]);

        if ($request->hasFile('foto')) {
            if (
                $product->foto &&
                Storage::disk('public')->exists($product->foto)
            ) {
                Storage::disk('public')->delete($product->foto);
            }

            $validated['foto'] = $request
                ->file('foto')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Barang berhasil diperbarui'
            );
    }

    public function destroy(Product $product)
    {
        if (
            $product->foto &&
            Storage::disk('public')->exists($product->foto)
        ) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Barang berhasil dihapus'
            );
    }
}
