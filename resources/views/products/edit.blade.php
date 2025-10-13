@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h3 class="mb-4 text-center text-danger">Edit Produk</h3>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="mx-auto" style="max-width: 600px;">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                class="form-control" 
                value="{{ old('name', $product->name) }}" 
                required>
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
                value="{{ old('price', $product->price) }}"
                required
                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>

        {{-- Stok (dropdown) --}}
        <div class="mb-3">
            <label for="stock" class="form-label">Stok</label>
            <select name="stock" id="stock" class="form-select" required>
                <option value="">Pilih Jumlah Stok</option>
                @for ($i = 1; $i <= 100; $i++)
                    <option value="{{ $i }}" {{ old('stock', $product->stock) == $i ? 'selected' : '' }}>
                        {{ $i }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- Satuan Produk --}}
        <div class="mb-3">
            <label for="unit" class="form-label">Satuan Produk</label>
            <select name="unit" id="unit" class="form-select" required>
                <option value="">Pilih Satuan</option>
                <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                <option value="ltr" {{ old('unit', $product->unit) == 'ltr' ? 'selected' : '' }}>Liter (ltr)</option>
                <option value="pcs" {{ old('unit', $product->unit) == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                <option value="box" {{ old('unit', $product->unit) == 'box' ? 'selected' : '' }}>Box</option>
            </select>
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui Produk</button>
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
