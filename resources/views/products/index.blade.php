@extends('layouts.app')

@section('content')
    <div class="border bg-white p-4">
        <div class="grid grid-cols-4 gap-4 mb-4">
            <div class="border p-4">
                <p class="text-gray-500 text-sm">Total barang</p>
                <h2 class="text-4xl font-bold">{{ $totalBarang }}</h2>
            </div>
            <div class="border p-4">
                <p class="text-gray-500 text-sm">Total kategori</p>
                <h2 class="text-4xl font-bold">{{ $totalKategori }}</h2>
            </div>
            <div class="border p-4">
                <p class="text-gray-500 text-sm">Stok menipis</p>
                <h2 class="text-4xl font-bold">{{ $stokMenipis }}</h2>
            </div>
            <div class="border p-4">
                <p class="text-gray-500 text-sm">Stok habis</p>
                <h2 class="text-4xl font-bold">{{ $stokHabis }}</h2>
            </div>
        </div>

        <form id="search-form" method="GET">
            <div class="flex gap-2 mb-4">
                <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama barang..." class="flex-1 border px-3 py-2">
                <select id="category-select" name="category" class="border px-3 py-2">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>

            </div>
        </form>

        <div id="table-container">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 border">
                        <th class="text-left p-2 border">Nama barang</th>
                        <th class="text-left p-2 border">Kategori</th>
                        <th class="text-left p-2 border">Stok</th>
                        <th class="text-left p-2 border">Satuan</th>
                        <th class="text-left p-2 border">Harga jual</th>
                        <th class="text-left p-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr x-data="{ openDeleteRow: false }">
                            <td class="border p-2">{{ $product->nama_barang }}</td>
                            <td class="border p-2">
                                {{ $product->category?->nama_kategori ?? '-' }}
                            </td>
                            <td class="border p-2">{{ $product->stok }}</td>
                            <td class="border p-2">{{ $product->satuan }}</td>
                            <td class="border p-2">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                            <td class="border p-2">
                                <div class="flex gap-1">
                                    <a href="{{ route('products.show', $product) }}"
                                        class="border px-2 py-1 text-sm bg-white hover:bg-gray-50">Detail</a>
                                    <a href="{{ route('products.edit', $product) }}"
                                        class="border border-blue-400 text-blue-700 px-2 py-1 text-sm bg-blue-50 hover:bg-blue-100">Edit</a>
                                    <button @click="openDeleteRow = true" type="button"
                                        class="border border-red-400 text-red-600 px-2 py-1 text-sm bg-red-50 hover:bg-red-100">
                                        Hapus
                                    </button>
                                    <div x-show="openDeleteRow"
                                        class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 p-4"
                                        x-cloak>
                                        <div
                                            class="bg-white border border-gray-300 rounded shadow-lg max-w-md w-full p-6 relative font-normal normal-case">
                                            <div class="flex items-start gap-4">
                                                <div
                                                    class="bg-red-50 border border-red-200 text-red-500 rounded p-2 flex-shrink-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        fill="currentColor" class="bi bi-exclamation-triangle"
                                                        viewBox="0 0 16 16">
                                                        <path
                                                            d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z" />
                                                        <path
                                                            d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-lg font-bold text-gray-800 mb-2 text-left">Hapus barang?
                                                    </h3>
                                                    <p class="text-sm text-gray-500 leading-relaxed text-left">
                                                        Data <strong
                                                            class="text-gray-700 font-semibold">{{ $product->nama_barang }}</strong>
                                                        akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat
                                                        dibatalkan.
                                                    </p>
                                                </div>
                                            </div>
                                            <div
                                                class="flex justify-end items-center gap-2 mt-6 pt-4 border-t border-gray-100">
                                                <button @click="openDeleteRow = false" type="button"
                                                    class="border border-gray-300 text-gray-700 px-4 py-1.5 rounded text-sm bg-white hover:bg-gray-50 font-medium">
                                                    Batal
                                                </button>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                    class="inline-block m-0 p-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="border border-red-300 text-red-500 px-4 py-1.5 rounded text-sm bg-red-50 hover:bg-red-100 font-medium">
                                                        Ya, Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border p-4 text-center">Belum ada data barang</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex justify-between mt-4">
                <div class="text-sm text-gray-500">
                    Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari
                    {{ $products->total() }} barang
                </div>
                <div>{{ $products->links() }}</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const categorySelect = document.getElementById('category-select');
            const tableContainer = document.getElementById('table-container');

            let typingTimer;
            const typingInterval = 500;

            function fetchLiveSearch() {

                const url = new URL(window.location.href);
                url.searchParams.set('search', searchInput.value);
                if (categorySelect.value) {
                    url.searchParams.set('category', categorySelect.value);
                } else {
                    url.searchParams.delete('category');
                }


                window.history.pushState({}, '', url);

                fetch(url)
                    .then(response => response.text())
                    .then(html => {

                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        const newTableContainer = doc.getElementById('table-container');
                        if (newTableContainer) {
                            tableContainer.innerHTML = newTableContainer.innerHTML;
                        }
                    })
                    .catch(error => console.error('Error saat live search:', error));
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(fetchLiveSearch, typingInterval);
            });

            categorySelect.addEventListener('change', fetchLiveSearch);
        });
    </script>
@endsection
