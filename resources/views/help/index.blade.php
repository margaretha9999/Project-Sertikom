@extends('layouts.app')

@section('content')
    <div class="space-y-4">

        <h2 class="text-base font-semibold text-gray-800 px-1">Panduan Penggunaan Sistem</h2>

        <div class="bg-white rounded border border-gray-200 p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Cara menambah barang baru</h3>
            <ul class="space-y-2.5 text-sm text-gray-600">
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">1</span>
                    <span>Buka halaman <strong class="text-gray-800 font-semibold">Dashboard</strong>, klik tombol <strong
                            class="text-gray-800 font-semibold">+ Tambah Barang</strong> di kanan atas.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">2</span>
                    <span>Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan
                        lainnya.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">3</span>
                    <span>Klik <strong class="text-gray-800 font-semibold">Simpan Barang</strong>. Barang akan muncul di
                        daftar dashboard.</span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded border border-gray-200 p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Cara update stok barang masuk</h3>
            <ul class="space-y-2.5 text-sm text-gray-600">
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">1</span>
                    <span>Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">2</span>
                    <span>Klik tombol <strong class="text-gray-800 font-semibold">Edit</strong> pada baris barang
                        tersebut.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">3</span>
                    <span>Ubah nilai <strong class="text-gray-800 font-semibold">Jumlah stok</strong> sesuai kondisi saat
                        ini, lalu klik <strong class="text-gray-800 font-semibold">Simpan Barang</strong>.</span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded border border-gray-200 p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Cara mengelola kategori</h3>
            <ul class="space-y-2.5 text-sm text-gray-600">
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">1</span>
                    <span>Buka halaman <strong class="text-gray-800 font-semibold">Kategori</strong> dari navigasi
                        atas.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">2</span>
                    <span>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="flex items-center justify-center w-5 h-5 bg-gray-50 border border-gray-200 text-gray-500 rounded text-xs font-medium flex-shrink-0 mt-0.5">3</span>
                    <span>Menghapus kategori tidak akan menghapus barang — barang akan menjadi tidak berkategori.</span>
                </li>
            </ul>
        </div>


        <div class="bg-gray-50 rounded border border-gray-200 p-4 flex items-center gap-2.5 text-sm text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-clock text-gray-400 flex-shrink-0" viewBox="0 0 16 16">
                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 1 1 14 0" />
            </svg>
            <span>Satuan barang diisi bebas sesuai kebutuhan — misalnya: <strong class="text-gray-800 font-semibold">pcs,
                    pack, box, kg, liter</strong>, dan lain-lain.</span>
        </div>

        <div class="bg-white rounded border border-gray-200 p-5 shadow-sm !mt-6">
            <h3 class="text-sm font-bold text-gray-800 mb-3 border-b border-gray-100 pb-2">Identitas</h3>
            <table class="text-sm text-gray-600 space-y-2 w-full max-w-xl">
                <tr class="align-top">
                    <td class="w-32 py-1 font-medium text-gray-500">Nama</td>
                    <td class="w-4 py-1 text-center">:</td>
                    <td class="py-1 font-semibold text-gray-800">Windi Agustina</td>
                </tr>
                <tr class="align-top">
                    <td class="py-1 font-medium text-gray-500">NIM</td>
                    <td class="text-center">:</td>
                    <td class="py-1 text-gray-800">2331740022</td>
                </tr>
                <tr class="align-top">
                    <td class="py-1 font-medium text-gray-500">Kelas</td>
                    <td class="text-center">:</td>
                    <td class="py-1 text-gray-800">3B Teknologi Informasi</td>
                </tr>
                <tr class="align-top">
                    <td class="py-1 font-medium text-gray-500">Alamat</td>
                    <td class="text-center">:</td>
                    <td class="py-1 text-gray-800 leading-relaxed">Jl H.Sulthon Desa Labruk Kidul, Lumajang</td>
                </tr>
                <tr class="align-top">
                    <td class="py-1 font-medium text-gray-500">Nomor Telepon</td>
                    <td class="text-center">:</td>
                    <td class="py-1 text-gray-800">085648126421</td>
                </tr>
                <tr class="align-top">
                    <td class="py-1 font-medium text-gray-500">Email</td>
                    <td class="text-center">:</td>
                    <td class="py-1 text-indigo-600 hover:underline">windiagustina2108@gmail.com</td>
                </tr>
            </table>
        </div>
    </div>
@endsection
