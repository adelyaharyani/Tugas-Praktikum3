@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="card">
    <h2>Master Produk</h2>
    <p>Berikut daftar produk yang tersimpan di sistem toko mahasiswa.</p>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">+ Tambah Produk</a>

    @if ($products->isEmpty())
        <p class="text-center text-muted">Belum ada produk.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead style="background-color: #b30000; color: white;">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Unit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->unit }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<style>
    .card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        max-width: 900px;
        margin: 30px auto;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    h2 {
        margin-bottom: 15px;
        color: #b30000;
    }
    .btn-primary {
        background-color: #b30000;
        border: none;
    }
    .btn-primary:hover {
        background-color: #990000;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 10px;
        text-align: left;
    }
</style>
@endsection
