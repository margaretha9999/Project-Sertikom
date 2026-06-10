@extends('layouts.app')

@section('content')

<h3>Panduan Penggunaan Sistem</h3>

<div class="card p-3">

    <h5>Cara Menambah Barang</h5>

    <ol>
        <li>Klik tombol Tambah Barang</li>
        <li>Isi data barang</li>
        <li>Klik Simpan</li>
    </ol>

    <hr>

    <h5>Cara Mengubah Barang</h5>

    <ol>
        <li>Klik tombol Edit</li>
        <li>Ubah data</li>
        <li>Klik Simpan</li>
    </ol>

    <hr>

    <h5>Biodata Peserta</h5>

    <table class="table">

        <tr>
            <td>Nama</td>
            <td>ISI NAMA ANDA</td>
        </tr>

        <tr>
            <td>NIM</td>
            <td>ISI NIM</td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td>ISI KELAS</td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>ISI ALAMAT</td>
        </tr>

        <tr>
            <td>Telepon</td>
            <td>ISI NO HP</td>
        </tr>

        <tr>
            <td>Email</td>
            <td>ISI EMAIL</td>
        </tr>

    </table>

</div>

@endsection