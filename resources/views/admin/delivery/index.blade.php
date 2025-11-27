@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Halaman Pengiriman</h1>
    <p class="lead">Selamat datang di halaman khusus untuk Pengirim. Di sini Anda dapat melihat daftar pesanan yang perlu dikirim.</p>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-truck me-1"></i>
            Daftar Pesanan Siap Kirim
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Alamat</th>
                        <th>Nama Produk</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->shipping_address }}</td>
                            <td>
                                @foreach($order->items as $item)
                                    {{ $item->product->name }} ({{ $item->quantity }}x)@if(!$loop->last),<br>@endif
                                @endforeach
                            </td>
                            <td>
                                @php
                                    $badgeClass = 'bg-warning text-dark';
                                    $statusText = $order->status;
                                    if ($order->status == 'shipped') {
                                        $badgeClass = 'bg-info text-dark';
                                    } elseif ($order->status == 'delivered') {
                                        $badgeClass = 'bg-success';
                                        $statusText = 'Selesai';
                                    }
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.delivery.edit', $order->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.delivery.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada pesanan yang perlu dikirim saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
