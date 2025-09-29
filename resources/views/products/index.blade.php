@extends('layouts.master')

@section('content')
<h2>Daftar Produk</h2>

@if(Auth::check() && Auth::user()->role === 'admin')
    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>
@endif

<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Gambar</th>
            @if(Auth::check() && Auth::user()->role === 'admin')
                <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->description }}</td>
            <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="80">
                @else
                    <span class="text-muted">Tidak ada gambar</span>
                @endif
            </td>
            @if(Auth::check() && Auth::user()->role === 'admin')
            <td>
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk?')">Hapus</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
@endsection