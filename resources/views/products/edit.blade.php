@extends('layouts.app')

@section('content')
    <div class="w-full px-4 py-2 bg-white border border-gray-200 rounded shadow-sm">

        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('products.show', $product->id) }}"
                class="border border-gray-300 text-gray-700 px-3 py-1 rounded text-sm bg-white hover:bg-gray-50">
                &lsaquo; Kembali
            </a>
            <h2 class="text-xl font-bold text-gray-800">Edit Barang</h2>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')


            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Foto barang</label>
                @if ($product->foto)
                    <div class="flex items-center gap-4 mb-3 p-2 border border-gray-200 rounded bg-gray-50 w-fit">
                        <img src="{{ asset('storage/' . $product->foto) }}" class="w-16 h-16 object-cover rounded border">
                        <div>
                            <p class="text-xs font-semibold text-gray-500">Foto Saat Ini</p>
                            <p class="text-xs text-gray-400">Akan diganti jika Anda memilih file baru di bawah.</p>
                        </div>
                    </div>
                @endif
                <div
                    class="border-2 border-dashed border-gray-300 rounded p-6 bg-gray-50 text-center relative hover:bg-gray-100 transition">
                    <input type="file" name="foto" id="fileInput"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">

                    <img id="imagePreview" src="#" alt="Preview"
                        class="hidden w-20 h-20 object-cover mb-2 rounded border mx-auto">

                    <div id="placeholderContent" class="flex flex-col items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#aaa"
                            class="bi bi-image mb-2" viewBox="0 0 16 16">
                            <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                            <path
                                d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z" />
                        </svg>
                        <p class="text-sm text-gray-600 font-medium">Klik untuk mengganti foto, atau seret file ke sini</p>
                        <button type="button"
                            class="mt-3 px-4 py-1 border border-gray-300 rounded text-xs font-medium bg-white text-gray-700 shadow-sm pointer-events-none">Ganti
                            Foto</button>
                    </div>
                </div>
                @error('foto')
                    <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                @enderror
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Nama barang <span
                        class="text-red-500">*</span></label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}"
                    class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400"
                    required>
                @error('nama_barang')
                    <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Kategori <span
                            class="text-red-500">*</span></label>
                    <select name="category_id"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm bg-white focus:outline-none focus:border-gray-400"
                        required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Satuan <span
                            class="text-red-500">*</span></label>
                    <select name="satuan"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm bg-white focus:outline-none focus:border-gray-400"
                        required>
                        <option value="pcs" {{ old('satuan', $product->satuan) == 'pcs' ? 'selected' : '' }}>pcs
                        </option>
                        <option value="pack" {{ old('satuan', $product->satuan) == 'pack' ? 'selected' : '' }}>pack
                        </option>
                        <option value="box" {{ old('satuan', $product->satuan) == 'box' ? 'selected' : '' }}>box
                        </option>
                        <option value="kg" {{ old('satuan', $product->satuan) == 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="liter" {{ old('satuan', $product->satuan) == 'liter' ? 'selected' : '' }}>liter
                        </option>
                    </select>
                    @error('satuan')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah stok <span
                            class="text-red-500">*</span></label>
                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400"
                        required>
                    @error('stok')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Stok minimum</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $product->stok_minimum) }}"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400">
                    @error('stok_minimum')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Harga jual (Rp)</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', $product->harga_jual) }}"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400">
                    @error('harga_jual')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Harga beli (Rp)</label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', $product->harga_beli) }}"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400">
                    @error('harga_beli')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Berat / ukuran</label>
                    <input type="text" name="berat_ukuran" value="{{ old('berat_ukuran', $product->berat_ukuran) }}"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400">
                    @error('berat_ukuran')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Lokasi simpan</label>
                    <input type="text" name="lokasi_simpan" value="{{ old('lokasi_simpan', $product->lokasi_simpan) }}"
                        class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400">
                    @error('lokasi_simpan')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                    class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('products.show', $product->id) }}"
                    class="border border-gray-300 text-gray-700 px-4 py-1.5 rounded text-sm bg-white hover:bg-gray-50">Batal</a>
                <button type="submit"
                    class="border border-green-500 text-green-600 px-4 py-1.5 rounded text-sm bg-green-50 hover:bg-green-100 font-medium">Simpan
                    Barang</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('placeholderContent');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden'); // Munculkan gambar baru
                    placeholder.classList.add('hidden'); // Sembunyikan ikon ganti foto
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
