@extends('layouts.app')

@section('styles')
<style>
    .profile-header {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: white;
        padding: 2rem;
        border-radius: .5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
        .profile-header img {
        width: 120px !important;
        height: 120px !important;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.3);
        border-radius: 50% !important;
    }
    .nav-tabs .nav-link {
        color: #495057;
    }
    .nav-tabs .nav-link.active {
        color: #000;
        background-color: #fff;
        border-color: #dee2e6 #dee2e6 #fff;
    }
    .card {
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
        border: 1px solid rgba(0,0,0,.09);
    }
</style>
@endsection

@section('content')
<div class="container py-5">

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="d-flex flex-column flex-md-row align-items-center col-3 mb-4">
            <img src="{{ Auth::user()->profile_photo_path ? asset('storage/' . Auth::user()->profile_photo_path) : 'https://via.placeholder.com/150' }}" alt="avatar"
                 class="rounded-circle img-fluid mb-3 mb-md-0">
            <div class="ms-md-4 text-center text-md-start">
                <h2 class="mb-1 text-uppercase" style="font-weight: 600">{{ Auth::user()->name }}</h2>
                <p class="text-muted h5" style="font-size: 1rem">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-4" id="profileTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab" aria-controls="history" aria-selected="true">
                <i class="bi bi-clock-history me-1"></i>Riwayat Pembelian
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications" type="button" role="tab" aria-controls="notifications" aria-selected="false">
                <i class="bi bi-bell me-1"></i>Notifikasi
                @if($notifications->count() > 0)
                    <span class="badge bg-primary rounded-pill ms-1">{{ $notifications->count() }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab" aria-controls="settings" aria-selected="false">
                <i class="bi bi-gear me-1"></i>Pengaturan Akun
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="profileTabContent">

        <!-- Purchase History Tab -->
        <div class="tab-pane fade show active" id="history" role="tabpanel" aria-labelledby="history-tab">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Riwayat Pembelian Anda</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Nama Produk</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status Pesanan</th>
                                    <th>Pembayaran</th>
                                    <th>Pengiriman</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>
                                            @foreach($order->items as $item)
                                                {{ $item->product->name }}@if(!$loop->last),<br>@endif
                                            @endforeach
                                        </td>
                                        <td>{{ $order->created_at->format('d M Y') }}</td>
                                        <td>{{ format_rupiah($order->total_amount) }}</td>
                                        <td>
                                            @php
                                                $badgeClass = 'bg-secondary';
                                                $statusText = ucfirst($order->status);

                                                if ($order->status == 'paid') {
                                                    $badgeClass = 'bg-primary';
                                                    $statusText = 'Paid';
                                                } elseif ($order->status == 'processing') {
                                                    $badgeClass = 'bg-warning text-dark';
                                                    $statusText = 'Processing';
                                                } elseif ($order->status == 'shipped') {
                                                    $badgeClass = 'bg-info text-dark';
                                                    $statusText = 'Shipped';
                                                } elseif ($order->status == 'delivered') {
                                                    $badgeClass = 'bg-success';
                                                    $statusText = 'Selesai';
                                                } elseif ($order->status == 'cancelled') {
                                                    $badgeClass = 'bg-danger';
                                                    $statusText = 'Cancelled';
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                                        </td>
                                        <td>
                                            @if($order->payment_status == 'paid')
                                                <span class="badge bg-success text-capitalize">Lunas</span>
                                            @elseif($order->payment_status == 'pending')
                                                <span class="badge bg-warning text-dark text-capitalize">Pending</span>
                                            @else
                                                <span class="badge bg-danger text-capitalize">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-uppercase">{{ $order->shipping_method }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">Anda belum memiliki riwayat pembelian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications Tab -->
        <div class="tab-pane fade" id="notifications" role="tabpanel" aria-labelledby="notifications-tab">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Notifikasi Terbaru</h5>
                    <div class="list-group">
                        @forelse ($notifications as $notification)
                            <div class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <p class="mb-1">{{ $notification['message'] }}</p>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($notification['time'])->diffForHumans() }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item">
                                <p class="mb-0 text-muted text-center py-3">Tidak ada notifikasi baru.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Settings Tab -->
        <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Informasi Profil</h5>
                            <p class="card-text text-muted small">Perbarui informasi profil dan alamat email akun Anda.</p>
                            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4">
                                @csrf
                                @method('patch')

                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama</label>
                                    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                                </div>
                                
                                <div class="mb-3">
                                    <label for="profile_photo" class="form-label">Foto Profil</label>
                                    <input class="form-control" type="file" id="profile_photo" name="profile_photo">
                                </div>

                                <button type="submit" class="btn btn-primary mt-2">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Ubah Password</h5>
                            <p class="card-text text-muted small">Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.</p>
                            <form method="post" action="{{ route('password.update') }}" class="mt-4">
                                @csrf
                                @method('put')

                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <input id="current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" />
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password Baru</label>
                                    <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" />
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" />
                                </div>

                                <button type="submit" class="btn btn-primary mt-2">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <div class="card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <p class="mb-0">Selesaikan sesi Anda saat ini.</p>
                            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <div class="card border-danger">
                        <div class="card-body">
                            <h5 class="card-title text-danger">Hapus Akun</h5>
                            <p class="card-text text-muted small">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
                            <button type="button" class="btn btn-danger mt-2" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
                                Hapus Akun
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Confirmation Modal -->
<div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
            @csrf
            @method('delete')

            <div class="modal-header">
                <h5 class="modal-title" id="confirmUserDeletionLabel">Konfirmasi Hapus Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus akun Anda? Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Silakan masukkan password Anda untuk mengonfirmasi.</p>
                <div class="mt-3">
                    <label for="delete-password" class="form-label">Password</label>
                    <input id="delete-password" name="password" type="password" class="form-control" placeholder="Password">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection
