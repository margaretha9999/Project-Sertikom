@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">Daftar Kategori</h2>
    </div>

    <div class="bg-white rounded border border-gray-200 p-4 shadow-sm">


        <form method="GET" action="{{ route('categories.index') }}" class="mb-4">
            <div class="w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                    class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-gray-400 placeholder-gray-400">
            </div>
        </form>


        <table class="w-full border-collapse border border-gray-200 text-left">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="p-2.5 text-sm font-semibold text-gray-600 border-r border-gray-200 w-[40%]">Nama kategori
                    </th>
                    <th class="p-2.5 text-sm font-semibold text-gray-600 border-r border-gray-200 w-[25%]">Jumlah barang
                    </th>
                    <th class="p-2.5 text-sm font-semibold text-gray-600 border-r border-gray-200 w-[20%]">Dibuat</th>
                    <th class="p-2.5 text-sm font-semibold text-gray-600 w-[15%] text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="p-2.5 text-sm text-gray-800 font-medium border-r border-gray-200">
                            {{ $category->nama_kategori }}
                        </td>

                        <td class="p-2.5 text-sm text-gray-600 border-r border-gray-200">
                            {{ $category->products_count }} barang
                        </td>

                        <td class="p-2.5 text-sm text-gray-600 border-r border-gray-200">
                            {{ $category->created_at ? $category->created_at->translatedFormat('j M Y') : '-' }}
                        </td>

                        <td class="p-2.5 text-sm text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('categories.edit', $category) }}"
                                    class="border border-indigo-300 text-indigo-600 px-3 py-1 rounded font-medium text-xs bg-indigo-50 hover:bg-indigo-100 transition">
                                    Edit
                                </a>

                                <button onclick="toggleModalKategori('{{ $category->id }}', true)" type="button"
                                    class="border border-red-300 text-red-500 bg-red-50 hover:bg-red-100 px-3 py-1 rounded font-medium text-xs transition">
                                    Hapus
                                </button>


                                <div id="modal-cat-delete-{{ $category->id }}"
                                    class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 p-4">
                                    <div
                                        class="bg-white border border-gray-300 rounded shadow-lg max-w-md w-full p-6 relative font-normal normal-case text-left">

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
                                                <h3 class="text-lg font-bold text-gray-800 mb-2">Hapus kategori?</h3>
                                                <p class="text-sm text-gray-500 leading-relaxed">
                                                    Data kategori <strong
                                                        class="text-gray-700 font-semibold">{{ $category->nama_kategori }}</strong>
                                                    akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat
                                                    dibatalkan.
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex justify-end items-center gap-2 mt-6 pt-4 border-t border-gray-100">
                                            <button onclick="toggleModalKategori('{{ $category->id }}', false)"
                                                type="button"
                                                class="border border-gray-300 text-gray-700 px-4 py-1.5 rounded text-sm bg-white hover:bg-gray-50 font-medium">
                                                Batal
                                            </button>
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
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
                        <td colspan="4" class="text-center p-4 text-sm text-gray-500">Belum ada kategori terdaftar</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 text-sm text-gray-400">
            {{ $categories->total() }} kategori terdaftar
        </div>

    </div>

    <script>
        function toggleModalKategori(id, show) {
            const modal = document.getElementById('modal-cat-delete-' + id);
            if (show) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }
    </script>
@endsection
