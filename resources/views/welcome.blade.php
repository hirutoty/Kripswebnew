@extends('layouts.app')

@push('styles')
<style>
    .colorful-modal .modal-content {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.25);
        overflow: hidden; /* Ensures border-radius is respected by children */
        transition: all 0.3s ease;
    }

    .colorful-modal.fade .modal-dialog {
        transform: translateY(-50px);
        transition: transform 0.4s ease-out;
    }

    .colorful-modal.show .modal-dialog {
        transform: translateY(0);
    }

    .colorful-modal .modal-header {
        background: linear-gradient(45deg, #ff9a2a, #ff5a5f);
        color: white;
        border-bottom: none;
        padding: 1.25rem 1.5rem;
    }

    .colorful-modal .modal-header .modal-title {
        font-weight: 700;
        font-size: 1.5rem;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
    }

    .colorful-modal .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
        transition: transform 0.3s ease;
    }
    .colorful-modal .btn-close:hover {
        transform: scale(1.2);
    }

    .colorful-modal .modal-body {
        background-color: #fdfdfd;
        padding: 2rem;
    }

    .colorful-modal .modal-body img {
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        transition: transform 0.3s ease;
        border: 4px solid white;
    }

    .colorful-modal .modal-body img:hover {
        transform: scale(1.03);
    }

    .colorful-modal .modal-footer {
        background-color: #f7f7f7;
        border-top: 1px solid #eee;
        padding: 1rem 1.5rem;
    }

    .colorful-modal .btn-primary,
    .colorful-modal .btn-success {
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 25px;
        border: none;
    }

    .colorful-modal .btn-primary:hover,
    .colorful-modal .btn-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    }

    #confirmAddToCart {
        background: linear-gradient(45deg, #007bff, #0056b3);
    }

    #confirmBuyNow {
        background: linear-gradient(45deg, #28a745, #1e7e34);
    }

    .colorful-modal h3 { /* Targets #modalProductName and #buyNowModalProductName */
        font-weight: 800;
        color: #333;
        font-size: 2rem;
    }

    .colorful-modal .fw-bold.fs-4 { /* Targets #modalProductPrice and #buyNowModalProductPrice */
        color: #ff5a5f;
        font-weight: 700 !important;
        font-size: 1.75rem !important;
    }

    .colorful-modal .form-control {
        border-radius: 10px;
        border: 2px solid #eee;
        transition: all 0.3s ease;
        padding: 10px;
    }

    .colorful-modal .form-control:focus {
        border-color: #ff9a2a;
        box-shadow: 0 0 10px rgba(255, 154, 42, 0.5);
    }
.product-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.product-card .card-img-top {
    aspect-ratio: 4 / 3;
    object-fit: cover;
    border-bottom: 3px solid var(--bs-primary);
    transition: transform 0.3s ease;
}

.product-card:hover .card-img-top {
    transform: scale(1.05);
}

.product-card .card-body {
    text-align: center;
}

.product-card .card-title {
    font-weight: 700;
    font-size: 1.25rem;
    color: #333;
}

.product-card .fw-bold {
    color: var(--bs-primary);
    font-size: 1.5rem;
}

.product-card .card-footer {
    background-color: #fff;
}

.btn-orange {
    background-color: #ff9a2a;
    color: white;
    font-weight: 600;
}

.btn-orange:hover {
    background-color: #ff7f00;
    color: white;
}

.btn-info.add-to-cart-btn {
    background-color: #17a2b8;
}
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <header class="hero-section text-center under-nav">
        <div class="container">
            <h1 class="display-4 fw-bold" data-aos="fade-up">{{ setting('home_hero_title') }}</h1>
            <p class="lead" data-aos="fade-up" data-aos-delay="100">{{ setting('home_hero_subtitle') }}</p>
            @php
                $wa_number = "6285876047371";
            @endphp

            @auth
                @php
                    $wa_message_user = "Hallo saya " . Auth::user()->name . " ingin membeli produk kripskuyy anda";
                    $wa_link_user = "https://wa.me/" . $wa_number . "?text=" . urlencode($wa_message_user);
                @endphp
                <a href="{{ $wa_link_user }}" target="_blank" class="btn btn-secondary btn-lg btn-gradient-outline" data-aos="fade-up" data-aos-delay="200"><i class="bi bi-whatsapp me-2"></i>Order via WhatsApp</a>
            @else
                <button type="button" class="btn btn-secondary btn-lg btn-gradient-outline" data-aos="fade-up" data-aos-delay="200" id="whatsapp-login-prompt">
                    <i class="bi bi-whatsapp me-2"></i>Order via WhatsApp
                </button>
            @endauth
        </div>
    </header>

    <!-- Produk Section -->
    <section id="products" class="py-5 section-gradient">
        <div class="container">
            <div class="text-center mb-5">
                <i class="bi bi-palette-fill fs-1 text-primary mb-3"></i>
                <h2 class="section-title">Varian Rasa</h2>
                <p class="lead text-muted">Pilih rasa favoritmu.</p>
            </div>

            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <div class="card product-card h-100">
                            <img src="{{ asset( $product->image) }}" class="card-img-top"
                                alt="{{ $product->name }}" onerror="this.onerror=null;this.src='https://via.placeholder.com/500x300.png?text={{urlencode($product->name)}}';">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">Stok: {{ $product->stock }}</p>
                                <p class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="card-footer bg-light border-0 px-2">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-orange btn-sm flex-grow-1 me-2" data-bs-toggle="modal" data-bs-target="#buyNowModal"
                                    data-product-name="{{ $product->name }}"
                                    data-product-image="{{ asset($product->image) }}"
                                    data-product-stock="{{ $product->stock }}"
                                    data-product-price-raw="{{ $product->price }}"
                                    data-product-id="{{ $product->id }}">Beli Sekarang</button>
                                    <button type="button" class="btn btn-info add-to-cart-btn" title="Masukkan Keranjang" data-bs-toggle="modal" data-bs-target="#addToCartModal"
                                    data-product-name="{{ $product->name }}"
                                    data-product-image="{{ asset($product->image) }}"
                                    data-product-stock="{{ $product->stock }}"
                                    data-product-price-raw="{{ $product->price }}"
                                    data-product-id="{{ $product->id }}">
                                        <i class="bi bi-cart-plus-fill" style="color: white"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Add to Cart Modal -->
    <div class="modal fade colorful-modal" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addToCartModalLabel">Masukkan ke Keranjang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center">
                            <img src="" id="modalProductImage" class="img-fluid" alt="Product Image">
                        </div>
                        <div class="col-md-6">
                            <h3 id="modalProductName"></h3>
                            <p class="fw-bold fs-4" id="modalProductPrice"></p>
                            <p class="text-muted">Stok tersedia: <span id="modalProductStock"></span></p>
                            <div class="mb-3">
                                <label for="quantityInput" class="form-label fw-bold">Jumlah:</label>
                                <input type="number" class="form-control" id="quantityInput" value="1" min="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Lanjutkan Belanja</button>
                    <button type="button" class="btn btn-primary" id="confirmAddToCart"><i class="bi bi-cart-plus-fill me-2"></i>Masukkan Keranjang</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Buy Now Modal -->
    <div class="modal fade colorful-modal" id="buyNowModal" tabindex="-1" aria-labelledby="buyNowModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyNowModalLabel">Beli Langsung</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center">
                            <img src="" id="buyNowModalProductImage" class="img-fluid" alt="Product Image">
                        </div>
                        <div class="col-md-6">
                            <h3 id="buyNowModalProductName"></h3>
                            <p class="fw-bold fs-4" id="buyNowModalProductPrice"></p>
                            <p class="text-muted">Stok tersedia: <span id="buyNowModalProductStock"></span></p>
                            <div class="mb-3">
                                <label for="buyNowQuantityInput" class="form-label fw-bold">Jumlah:</label>
                                <input type="number" class="form-control" id="buyNowQuantityInput" value="1" min="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" id="confirmBuyNow"><i class="bi bi-bag-check-fill me-2"></i>Lanjutkan ke Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Deskripsi Section -->
    <section id="description" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5" data-aos="fade-right">
                    <img src="../../images/Apaitu2.jpg" class="img-fluid rounded shadow-lg" alt="Deskripsi KripsKuyy">
                </div>
                <div class="col-md-7" data-aos="fade-left">
                    <h2 class="section-title">{{ setting('home_desc_title') }}</h2>
                    <p class="lead text-muted">
                        {{ setting('home_desc_text') }}
                    </p>
                    <a href="#products" class="btn btn-primary mt-3">Lihat Varian Rasa</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Pemesanan Section -->
    <section id="order-flow" class="py-5 section-gradient">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">{{ setting('home_flow_title') }}</h2>
                <p class="lead text-muted">{{ setting('home_flow_subtitle') }}</p>
            </div>
            <div class="row text-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4">
                        <i class="bi bi-mouse flow-icon mb-3"></i>
                        <h4>{{ setting('home_flow_1_title') }}</h4>
                        <p>{{ setting('home_flow_1_text') }}</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4">
                        <i class="bi bi-credit-card flow-icon mb-3"></i>
                        <h4>{{ setting('home_flow_2_title') }}</h4>
                        <p>{{ setting('home_flow_2_text') }}</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-4">
                        <i class="bi bi-truck flow-icon mb-3"></i>
                        <h4>{{ setting('home_flow_3_title') }}</h4>
                        <p>{{ setting('home_flow_3_text') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        function formatRupiah(number) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
        }

        function showLoginPrompt(title) {
            Swal.fire({
                title: title || 'Anda Belum Login',
                text: "Silakan login terlebih dahulu untuk melanjutkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Login Sekarang',
                cancelButtonText: 'Nanti Saja'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route('login') }}';
                }
            });
        }

        // === Add to Cart Logic ===
        var addToCartModal = document.getElementById('addToCartModal');
        var cartProductId;
        var cartBasePrice = 0;

        addToCartModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var productName = button.getAttribute('data-product-name');
            var productImage = button.getAttribute('data-product-image');
            var productStock = button.getAttribute('data-product-stock');
            cartBasePrice = parseFloat(button.getAttribute('data-product-price-raw'));
            cartProductId = button.getAttribute('data-product-id');

            var modalTitle = addToCartModal.querySelector('.modal-title');
            var modalProductImage = addToCartModal.querySelector('#modalProductImage');
            var modalProductName = addToCartModal.querySelector('#modalProductName');
            var modalProductPrice = addToCartModal.querySelector('#modalProductPrice');
            var modalProductStock = addToCartModal.querySelector('#modalProductStock');
            var quantityInput = addToCartModal.querySelector('#quantityInput');

            modalTitle.textContent = 'Masukkan ' + productName + ' ke Keranjang';
            modalProductImage.src = productImage;
            modalProductName.textContent = productName;
            modalProductStock.textContent = productStock;
            quantityInput.max = productStock;
            quantityInput.value = 1;

            updateCartPrice(); // Initial price update

            function updateCartPrice() {
                var quantity = parseInt(quantityInput.value) || 0;
                var totalPrice = cartBasePrice * quantity;
                modalProductPrice.textContent = formatRupiah(totalPrice);
            }

            quantityInput.addEventListener('input', updateCartPrice);
        });

        var confirmAddToCartButton = document.getElementById('confirmAddToCart');
        confirmAddToCartButton.addEventListener('click', function () {
            @auth
                var quantity = document.getElementById('quantityInput').value;

                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: cartProductId,
                        quantity: quantity
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        addToCartModal.querySelector('.btn-close').click();
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.success,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                        var cartCountBadge = document.getElementById('cart-count-badge');
                        if(cartCountBadge) {
                            cartCountBadge.textContent = data.cart_count;
                        }
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.error || 'Terjadi kesalahan saat menambahkan produk.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Tidak dapat terhubung ke server.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            @else
                showLoginPrompt('Login untuk Menambah ke Keranjang');
            @endauth
        });

        // === Buy Now Logic ===
        var buyNowModal = document.getElementById('buyNowModal');
        var buyNowProductId;
        var buyNowBasePrice = 0;

        buyNowModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var productName = button.getAttribute('data-product-name');
            var productImage = button.getAttribute('data-product-image');
            var productStock = button.getAttribute('data-product-stock');
            buyNowBasePrice = parseFloat(button.getAttribute('data-product-price-raw'));
            buyNowProductId = button.getAttribute('data-product-id');

            var modalTitle = buyNowModal.querySelector('.modal-title');
            var modalProductImage = buyNowModal.querySelector('#buyNowModalProductImage');
            var modalProductName = buyNowModal.querySelector('#buyNowModalProductName');
            var modalProductPrice = buyNowModal.querySelector('#buyNowModalProductPrice');
            var modalProductStock = buyNowModal.querySelector('#buyNowModalProductStock');
            var quantityInput = buyNowModal.querySelector('#buyNowQuantityInput');

            modalTitle.textContent = 'Beli Langsung: ' + productName;
            modalProductImage.src = productImage;
            modalProductName.textContent = productName;
            modalProductStock.textContent = productStock;
            quantityInput.max = productStock;
            quantityInput.value = 1;

            updateBuyNowPrice(); // Initial price update

            function updateBuyNowPrice() {
                var quantity = parseInt(quantityInput.value) || 0;
                var totalPrice = buyNowBasePrice * quantity;
                modalProductPrice.textContent = formatRupiah(totalPrice);
            }

            quantityInput.addEventListener('input', updateBuyNowPrice);
        });

        var confirmBuyNowButton = document.getElementById('confirmBuyNow');
        confirmBuyNowButton.addEventListener('click', function () {
            @auth
                var quantity = document.getElementById('buyNowQuantityInput').value;

                // Redirect to checkout page with product id and quantity
                var checkoutUrl = new URL('{{ route("checkout.index") }}');
                checkoutUrl.searchParams.append('product_id', buyNowProductId);
                checkoutUrl.searchParams.append('quantity', quantity);

                window.location.href = checkoutUrl.toString();
            @else
                showLoginPrompt('Login untuk Melanjutkan Checkout');
            @endauth
        });

        const whatsappLoginPromptButton = document.getElementById('whatsapp-login-prompt');
        if (whatsappLoginPromptButton) {
            whatsappLoginPromptButton.addEventListener('click', function() {
                showLoginPrompt('Login untuk Order via WhatsApp');
            });
        }
    });
</script>
@endpush
