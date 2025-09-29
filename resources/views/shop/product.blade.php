@extends('layouts.master')

@section('content')
@if(Auth::check() && Auth::user()->role === 'admin')
    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>
@endif

<div class="row">
    <div class="col-md-6">
        <img src="https://via.placeholder.com/400x300?text=Produk+1" class="img-fluid" alt="Produk 1">
    </div>
    <div class="col-md-6">
        <h2>Produk 1</h2>
        <p>Deskripsi lengkap produk 1. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        <h4 class="text-primary">Rp100.000</h4>
        <form>
            <div class="mb-3">
                <label for="qty" class="form-label">Jumlah</label>
                <input type="number" class="form-control" id="qty" value="1" min="1">
            </div>
            <button type="submit" class="btn btn-success">Tambah ke Keranjang</button>
        </form>
    </div>
</div>
@endsection
