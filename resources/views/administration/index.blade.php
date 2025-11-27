@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Halaman Administrasi</h1>
    <p class="lead">Selamat datang di halaman khusus untuk Administrasi. Di sini Anda dapat mengelola laporan keuangan, daftar pembelian, dan daftar pembeli yang sudah membayar.</p>
    
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Laporan Keuangan</h5>
            <p class="card-text">Ringkasan laporan keuangan akan muncul di sini.</p>
            <a href="#" class="btn btn-primary">Lihat Detail Laporan</a>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title">Daftar Pembelian</h5>
            <p class="card-text">Daftar semua pembelian akan muncul di sini.</p>
            <a href="#" class="btn btn-primary">Lihat Daftar Pembelian</a>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title">Daftar Pembeli Sudah Bayar</h5>
            <p class="card-text">Daftar pembeli yang sudah menyelesaikan pembayaran akan muncul di sini.</p>
            <a href="#" class="btn btn-primary">Lihat Daftar Pembeli</a>
        </div>
    </div>
</div>
@endsection
