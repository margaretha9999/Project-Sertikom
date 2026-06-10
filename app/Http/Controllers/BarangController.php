<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('kategori')
            ->latest()
            ->paginate(10);

        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'    => 'required',
            'nama_barang'    => 'required',
            'stok'           => 'required|integer',

            'satuan'         => 'nullable|string|max:50',
            'stok_minimum'   => 'nullable|integer',

            'harga'          => 'nullable|numeric',
            'harga_beli'     => 'nullable|numeric',

            'berat_ukuran'   => 'nullable|string|max:100',
            'lokasi_simpan'  => 'nullable|string|max:100',

            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'      => 'nullable',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('barang', 'public');
        }

        Barang::create([
            'category_id'    => $request->kategori_id,
            'nama_barang'    => $request->nama_barang,
            'foto'           => $foto,

            'stok'           => $request->stok,
            'stok_minimum'   => $request->stok_minimum,

            'satuan'         => $request->satuan,

            'harga_beli'     => $request->harga_beli,
            'harga_jual'     => $request->harga,

            'berat'          => $request->berat_ukuran,

            'lokasi_simpan'  => $request->lokasi_simpan,

            'deskripsi'      => $request->deskripsi,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();

        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_barang' => 'required',
            'stok'        => 'required|integer',
        ]);

        if ($request->hasFile('foto')) {

            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }

            $barang->foto = $request->file('foto')
                ->store('barang', 'public');
        }

        $barang->update([
            'category_id'    => $request->kategori_id,
            'nama_barang'    => $request->nama_barang,

            'stok'           => $request->stok,
            'stok_minimum'   => $request->stok_minimum,

            'satuan'         => $request->satuan,

            'harga_beli'     => $request->harga_beli,
            'harga_jual'     => $request->harga,

            'berat'          => $request->berat_ukuran,

            'lokasi_simpan'  => $request->lokasi_simpan,

            'deskripsi'      => $request->deskripsi,

            'foto'           => $barang->foto,
        ]);

        if ($request->from === 'dashboard') {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Barang berhasil diperbarui');
        }

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Request $request, Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        if ($request->from === 'dashboard') {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Barang berhasil dihapus');
        }

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}