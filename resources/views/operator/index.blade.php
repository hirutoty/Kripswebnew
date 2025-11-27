@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Halaman Operator</h1>
    <p class="lead">Selamat datang di halaman khusus untuk Operator. Di sini Anda dapat mengelola stok barang dan status pemesanan.</p>
    
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Stok Barang</h5>
            <p class="card-text">Informasi stok barang akan muncul di sini.</p>
            <a href="#" class="btn btn-primary">Lihat Stok</a>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title">Status Pemesanan</h5>
            <p class="card-text">Daftar pemesanan dan statusnya (dibuat, dikemas, dikirim) akan muncul di sini.</p>
            <a href="#" class="btn btn-primary">Kelola Pemesanan</a>
        </div>
    </div>
</div>
@endsection
