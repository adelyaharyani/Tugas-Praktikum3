@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h3 class="mb-4 text-center text-danger">Tambah Produk Baru</h3>

    <form action="{{ route('products.store') }}" method="POST" class="mx-auto" style="max-width: 600px;">
        @csrf

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        {{-- Harga (input biasa) --}}
        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input 
                type="text" 
                name="price" 
                id="price" 
                class="form-control" 
                placeholder="Contoh: 15000" 
                required
                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>

        {{-- Stok (dropdown) --}}
        <div class="mb-3">
            <label for="stock" class="form-label">Stok</label>
            <select name="stock" id="stock" class="form-select" required>
                <option value="" selected>Pilih Jumlah Stok</option>
                @for ($i = 1; $i <= 100; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        {{-- Satuan Produk --}}
        <div class="mb-3">
            <label for="unit" class="form-label">Satuan Produk</label>
            <select name="unit" id="unit" class="form-select" required>
                <option value="" selected>Pilih Satuan</option>
                <option value="kg">Kilogram (kg)</option>
                <option value="ltr">Liter (ltr)</option>
                <option value="pcs">Pieces (pcs)</option>
                <option value="box">Box</option>
            </select>
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
        </div>
    </form>

    <style>
        h3 {
            color: #b30000;
        }
        .btn-primary {
            background-color: #b30000;
            border: none;
        }
        .btn-primary:hover {
            background-color: #990000;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
    </style>
@endsection
