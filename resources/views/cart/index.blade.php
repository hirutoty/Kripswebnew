@extends('layouts.app')

@push('styles')
<style>
    :root {
        --bs-primary-rgb: 13, 110, 253;
        --bs-secondary-rgb: 108, 117, 125;
        --custom-gradient: linear-gradient(45deg, rgba(var(--bs-primary-rgb), 0.8), rgba(var(--bs-secondary-rgb), 0.8));
    }

    body {
        background-color: #e9ecef;
    }

    .cart-container {
        padding: 2rem;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .cart-title h1 {
        font-size: 3.5rem;
        font-weight: 900;
        color: #333;
        position: relative;
        display: inline-block;
        padding-bottom: 0.5rem;
    }

    

    .cart-item {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cart-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .cart-item img {
        border-radius: 10px;
    }

    .summary-card {
        background-color: #fff;
        border-radius: 15px;
        padding: 2rem;
        position: sticky;
        top: 100px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .summary-card h5 {
        font-weight: 800;
        color: transparent;
        background: var(--custom-gradient);
        -webkit-background-clip: text;
        background-clip: text;
    }

    #checkout-btn {
        background: var(--custom-gradient);
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 4px 15px rgba(var(--bs-primary-rgb), 0.4);
        font-weight: 600;
    }

    #checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb), 0.5);
    }
    
    .quantity-input {
        border-left: none;
        border-right: none;
    }
    
    .remove-btn {
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@section('content')
<div class="container py-5 cart-container">
    <div class="text-center mb-5 cart-title">
        <h1 class="mb-4 fw-bold">Keranjang Belanja Anda</h1>
    </div>

    @if(count($cart) > 0)
        <div class="row">
            <div class="col-lg-8">
                @php $total = 0; @endphp
                @foreach($cart as $id => $details)
                    @php $total += $details['price'] * $details['quantity']; @endphp
                    <div class="card mb-3 cart-item" data-id="{{ $id }}" data-price="{{ $details['price'] }}">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <img src="{{ asset($details['image']) }}" class="img-fluid rounded" alt="{{ $details['name'] }}">
                                </div>
                                <div class="col-md-3">
                                    <h5 class="card-title mb-0">{{ $details['name'] }}</h5>
                                    <p class="card-text text-muted">{{ format_rupiah($details['price']) }}</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary quantity-btn" data-action="decrease">-</button>
                                        <input type="text" class="form-control text-center quantity-input" value="{{ $details['quantity'] }}" readonly>
                                        <button class="btn btn-outline-secondary quantity-btn" data-action="increase">+</button>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <p class="fw-bold mb-0 item-subtotal">{{ format_rupiah($details['price'] * $details['quantity']) }}</p>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button class="btn btn-sm btn-danger remove-btn"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="col-lg-4">
                <div class="card summary-card" style="top: 20px;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Ringkasan Pesanan</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total
                                <span id="cart-total" class="fw-bold fs-5 text-primary">{{ format_rupiah($total) }}</span>
                            </li>
                        </ul>
                        <a href="{{ route('checkout.index') }}" id="checkout-btn" class="btn btn-primary w-100 mt-3">Lanjutkan ke Checkout</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 mt-2">Lanjutkan Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 5rem;"></i>
                <h3 class="mt-3">Keranjang belanja Anda kosong.</h3>
                <p class="text-muted">Sepertinya Anda belum menambahkan apa pun ke keranjang Anda.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-2">Mulai Belanja</a>
            </div>
        </div>
    @endif

    <!-- Suggested Products -->
    @if(isset($suggestedProducts) && $suggestedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-3">Anda Mungkin Juga Suka</h3>
        </div>
        @foreach($suggestedProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="fw-bold">{{ format_rupiah($product->price) }}</p>
                    </div>
                    <div class="card-footer bg-light border-0 text-center">
                         <a href="{{ route('home') }}#products" class="btn btn-secondary btn-sm">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cartItemsContainer = document.querySelector('.col-lg-8');

        function formatCurrency(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function updateTotals() {
            let cartTotal = 0;
            document.querySelectorAll('.cart-item').forEach(item => {
                const price = parseFloat(item.dataset.price);
                const quantity = parseInt(item.querySelector('.quantity-input').value);
                const subtotal = price * quantity;
                cartTotal += subtotal;

                item.querySelector('.item-subtotal').textContent = formatCurrency(subtotal);
            });

            const totalElement = document.getElementById('cart-total');
            if (totalElement) {
                totalElement.textContent = formatCurrency(cartTotal);
            }
        }

        function updateCartOnServer(productId, quantity) {
            fetch('{{ route("cart.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: productId, quantity: quantity })
            });
        }

        function removeFromCartOnServer(productId) {
            return fetch('{{ route("cart.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: productId })
            });
        }

        if (cartItemsContainer) {
            cartItemsContainer.addEventListener('click', function(e) {
                const quantityBtn = e.target.closest('.quantity-btn');
                const removeBtn = e.target.closest('.remove-btn');

                if (quantityBtn) {
                    const action = quantityBtn.dataset.action;
                    const input = quantityBtn.parentElement.querySelector('.quantity-input');
                    let currentValue = parseInt(input.value);

                    if (action === 'increase') {
                        currentValue++;
                    } else if (action === 'decrease' && currentValue > 1) {
                        currentValue--;
                    }
                    
                    input.value = currentValue;
                    const cartItem = quantityBtn.closest('.cart-item');
                    const productId = cartItem.dataset.id;
                    
                    updateTotals();
                    updateCartOnServer(productId, currentValue);
                }

                if (removeBtn) {
                    const cartItem = removeBtn.closest('.cart-item');
                    const productId = cartItem.dataset.id;
                    
                    Swal.fire({
                        title: 'Hapus Produk?',
                        text: "Anda yakin ingin menghapus produk ini dari keranjang?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            removeFromCartOnServer(productId).then(() => {
                                cartItem.remove();
                                updateTotals();
                                var cartCountBadge = document.getElementById('cart-count-badge');
                                if(cartCountBadge) {
                                    let newCount = document.querySelectorAll('.cart-item').length;
                                    cartCountBadge.textContent = newCount;
                                }
                            });
                        }
                    });
                }
            });
        }

        if (document.querySelectorAll('.cart-item').length > 0) {
            updateTotals();
        }
    });
</script>
@endpush