<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $query = Category::withCount('products');

        if ($request->filled('search')) {

            $query->where(
                'nama_kategori',
                'like',
                '%' . $request->search . '%'
            );
        }

        $categories = $query
            ->latest()
            ->paginate(10);

        return view(
            'categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        return view('categories.create');
    }

public function store(Request $request)
{
    $request->validate([
        'nama_kategori' => 'required|max:255',
        'deskripsi' => 'nullable'
    ]);

    Category::create([
        'nama_kategori' => $request->nama_kategori,
        'deskripsi' => $request->deskripsi,
    ]);

    return redirect()
        ->route('kategori.index')
        ->with('success', 'Kategori berhasil ditambahkan');
}

    public function edit(Category $category)
    {
        return view(
            'categories.edit',
            compact('category')
        );
    }

    public function update(
        Request $request,
        Category $category
    ) {
        $validated = $request->validate([

            'nama_kategori' => 'required|max:255',

            'deskripsi' => 'nullable'
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui'
            );
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil dihapus'
            );
    }
}
