@extends('layouts.master')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Cari produk...">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>
</div>
<div class="row">
    @for($i = 1; $i <= 8; $i++)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            <img src="https://via.placeholder.com/300x200?text=Produk+{{ $i }}" class="card-img-top" alt="Produk {{ $i }}">
            <div class="card-body">
                <h5 class="card-title">Produk {{ $i }}</h5>
                <p class="card-text">Deskripsi singkat produk {{ $i }}.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-primary">Rp{{ number_format(100000 * $i, 0, ',', '.') }}</span>
                    <a href="#" class="btn btn-success btn-sm">Beli</a>
                </div>
            </div>
        </div>
    </div>
    @endfor
</div>
@endsection