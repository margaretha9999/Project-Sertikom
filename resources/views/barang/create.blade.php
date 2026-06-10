@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0">

```
<div class="card-header bg-pink text-white">
    <h4 class="mb-0">Tambah Barang Baru</h4>
</div>

<div class="card-body">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-4">

            <label class="fw-bold mb-2">
                Foto Barang
            </label>

            <div class="border rounded p-5 text-center">

                <i class="bi bi-image fs-1 text-secondary"></i>

                <p class="mt-2 mb-1">
                    Klik untuk memilih foto, atau seret file ke sini
                </p>

                <small class="text-muted d-block mb-3">
                    Format JPG, PNG — Maks. 2 MB
                </small>

                <input type="file"
                       name="foto"
                       class="form-control">

            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Nama Barang *
                </label>

                <input type="text"
                       name="nama_barang"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Satuan *
                </label>

                <input type="text"
                       name="satuan"
                       class="form-control"
                       placeholder="pcs">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Kategori *
                </label>

                <select name="kategori_id"
                        class="form-select"
                        required>

                    <option value="">
                        Pilih kategori
                    </option>

                    @foreach($kategoris as $kategori)

                <option value="{{ $kategori->id }}">
                    {{ $kategori->nama_kategori }}
                </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Stok Minimum
                </label>

                <input type="number"
                       name="stok_minimum"
                       class="form-control"
                       value="20">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Jumlah Stok *
                </label>

                <input type="number"
                       name="stok"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Harga Beli (Rp)
                </label>

                <input type="number"
                       name="harga_beli"
                       class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Harga Jual (Rp)
                </label>

                <input type="number"
                       name="harga"
                       class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Berat / Ukuran
                </label>

                <input type="text"
                       name="berat_ukuran"
                       class="form-control"
                       placeholder="500 gram">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Lokasi Simpan
                </label>

                <input type="text"
                       name="lokasi_simpan"
                       class="form-control"
                       placeholder="Rak A-3">
            </div>

            <div class="col-12 mb-3">

                <label class="form-label">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          rows="4"
                          class="form-control"></textarea>

            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary">

                Batal

            </a>

            <button type="submit"
                    class="btn btn-success">

                Simpan Barang

            </button>

        </div>

    </form>

</div>
```

</div>

@endsection
