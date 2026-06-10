@extends('layouts.app')

@section('content')
    <div class="w-full px-4 py-2" x-data="{ openDelete: false }">

        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}"
                    class="border border-gray-300 text-gray-700 px-3 py-1 rounded text-sm bg-white hover:bg-gray-50">
                    &lsaquo; Kembali
                </a>
                <h2 class="text-xl font-bold text-gray-800">Detail Barang</h2>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}"
                    class="border border-indigo-400 text-indigo-600 px-4 py-1.5 rounded text-sm bg-indigo-50 hover:bg-indigo-100 font-medium">
                    Edit Barang
                </a>
                <button @click="openDelete = true"
                    class="border border-red-300 text-red-500 px-4 py-1.5 rounded text-sm bg-red-50 hover:bg-red-100 font-medium">
                    Hapus
                </button>
            </div>
        </div>

        <div class="flex items-start gap-4 mb-6">
            <div class="w-24 h-24 bg-gray-50 border border-gray-200 rounded flex items-center justify-center flex-shrink-0">
                @if ($product->foto)
                    <img src="{{ asset('storage/' . $product->foto) }}" class="w-full h-full object-cover rounded"
                        alt="{{ $product->nama_barang }}">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#aaa" class="bi bi-image"
                        viewBox="0 0 16 16">
                        <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                        <path
                            d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z" />
                    </svg>
                @endif
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $product->nama_barang }}</h3>
                <span
                    class="inline-block bg-gray-100 text-gray-600 border border-gray-200 text-xs px-4 py-1 rounded font-medium">
                    {{ $product->category?->nama_kategori ?? '-' }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Jumlah stok</div>
                <div class="font-semibold text-gray-800 text-sm md:text-base">{{ $product->stok }} {{ $product->satuan }}
                </div>
            </div>
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Stok minimum</div>
                <div class="font-semibold text-gray-800 text-sm md:text-base">{{ $product->stok_minimum }}
                    {{ $product->satuan }}</div>
            </div>
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Harga jual</div>
                <div class="font-semibold text-gray-800 text-sm md:text-base">Rp
                    {{ number_format($product->harga_jual, 0, ',', '.') }}</div>
            </div>
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Harga beli</div>
                <div class="font-semibold text-gray-800 text-sm md:text-base">Rp
                    {{ number_format($product->harga_beli, 0, ',', '.') }}</div>
            </div>
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Berat / ukuran</div>
                <div class="font-semibold text-gray-800 text-sm md:text-base">{{ $product->berat_ukuran }}</div>
            </div>
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Lokasi simpan</div>
                <div class="font-semibold text-gray-800 text-sm md:text-base">{{ $product->lokasi_simpan }}</div>
            </div>
        </div>

        <div class="w-full mb-6">
            <div class="bg-gray-50 border border-gray-200 p-3 rounded">
                <div class="text-xs text-gray-400 mb-0.5">Deskripsi</div>
                <div class="text-gray-600 text-sm leading-relaxed">
                    {{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}
                </div>
            </div>
        </div>

        <div x-show="openDelete" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 p-4"
            x-cloak>
            <div class="bg-white border border-gray-300 rounded shadow-lg max-w-md w-full p-6 relative">
                <div class="flex items-start gap-4">
                    <div class="bg-red-50 border border-red-200 text-red-500 rounded p-2 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-exclamation-triangle" viewBox="0 0 16 16">
                            <path
                                d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z" />
                            <path
                                d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 text-left">Hapus barang?</h3>
                        <p class="text-sm text-gray-500 leading-relaxed text-left">
                            Data <strong class="text-gray-700 font-semibold">{{ $product->nama_barang }}</strong> akan
                            dihapus secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end items-center gap-2 mt-6 pt-4 border-t border-gray-100">
                    <button @click="openDelete = false" type="button"
                        class="border border-gray-300 text-gray-700 px-4 py-1.5 rounded text-sm bg-white hover:bg-gray-50 font-medium">
                        Batal
                    </button>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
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
@endsection
