@extends('layouts.master')

@section('content')
<h2>Keranjang Belanja</h2>
<table class="table">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Produk 1</td>
            <td>2</td>
            <td>Rp100.000</td>
            <td>Rp200.000</td>
            <td><button class="btn btn-danger btn-sm">Hapus</button></td>
        </tr>
        <!-- Tambahkan baris lain sesuai isi keranjang -->
    </tbody>
</table>
<a href="#" class="btn btn-primary">Checkout</a>
@endsection