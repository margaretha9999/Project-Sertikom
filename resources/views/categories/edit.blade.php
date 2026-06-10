@extends('layouts.app')

@section('content')
    <div class="bg-white rounded border border-gray-200 p-6 shadow-sm">

        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('categories.index') }}"
                class="border border-gray-300 text-gray-600 px-2.5 py-1 text-xs rounded bg-white hover:bg-gray-50 transition">
                &lt; Kembali
            </a>
            <h2 class="text-lg font-bold text-gray-800">Tambah Kategori</h2>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded text-sm mb-4">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $category->nama_kategori) }}"
                    class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400 text-gray-800">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Deskripsi (opsional)
                </label>
                <textarea name="deskripsi" rows="3" placeholder="Produk berbahan dasar ayam beku..."
                    class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400 text-gray-800 placeholder-gray-300">{{ old('deskripsi', $category->deskripsi) }}</textarea>
            </div>

            <div class="flex justify-end items-center gap-2 pt-4 border-t border-gray-100">
                <a href="{{ route('categories.index') }}"
                    class="border border-gray-300 text-gray-700 px-4 py-1.5 rounded text-sm bg-white hover:bg-gray-50 font-medium transition">
                    Batal
                </a>

                <button type="submit"
                    class="border border-green-500 text-green-600 px-4 py-1.5 rounded text-sm bg-white hover:bg-green-50 font-medium transition">
                    Simpan Kategori
                </button>
            </div>

        </form>
    </div>
@endsection
