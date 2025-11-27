@extends('layouts.app')

@push('styles')
<style>
:root {
    --bs-primary-rgb: 13, 110, 253;
    --bs-secondary-rgb: 108, 117, 125;
    --custom-gradient: linear-gradient(45deg, rgba(var(--bs-primary-rgb), 0.8), rgba(var(--bs-secondary-rgb), 0.8));
}

body {
    background-color: #e9ecef; /* A light grey background */
}

.checkout-container {
    padding-top: 4rem;
    padding-bottom: 4rem;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.checkout-title h1 {
    font-size: 3.5rem;
    font-weight: 900;
    color: #333;
    position: relative;
    display: inline-block;
    padding-bottom: 0.5rem;
}

.checkout-title h1::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 50%;
    height: 4px;
    background: var(--custom-gradient);
    border-radius: 2px;
}

.accordion-item {
    border: none;
    margin-bottom: 1rem;
    border-radius: 15px !important;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.accordion-button {
    font-weight: 600;
    color: #000;
}

.accordion-button:not(.collapsed) {
    color: #fff;
    background: var(--custom-gradient);
}

.accordion-button:focus {
    box-shadow: none;
}

.accordion-button .badge {
    font-size: 1rem;
    font-weight: 700;
}

.order-summary-card {
    background-color: #fff;
    border-radius: 15px;
    padding: 2rem;
    position: sticky;
    top: 100px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.order-summary-card h3 {
    font-weight: 800;
    color: transparent;
    background: var(--custom-gradient);
    -webkit-background-clip: text;
    background-clip: text;
}

.product-summary img {
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.product-summary:hover img {
    transform: scale(1.05);
}

.summary-item.total span {
    font-size: 1.5rem;
    font-weight: 700;
    color: #28a745; /* A success green color */
}

#create-order-btn {
    background: var(--custom-gradient);
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 4px 15px rgba(var(--bs-primary-rgb), 0.4);
}

#create-order-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb), 0.5);
}

.form-control:focus, .form-select:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
    .checkout-container {
        padding-top: 4rem;
        padding-bottom: 4rem;
    }
    .order-summary-card {
        background-color: #f8f9fa;
        border-radius: 15px;
        padding: 2rem;
        position: sticky;
        top: 100px;
    }
    .order-summary-card h3 {
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
        font-weight: 700;
    }
    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    .summary-item.total {
        font-size: 1.25rem;
        font-weight: bold;
        border-top: 2px solid #dee2e6;
        padding-top: 1rem;
        margin-top: 1rem;
    }
    .product-summary img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 1rem;
    }
    .product-summary {
        display: flex;
        align-items: center;
    }

    /* Accordion and Custom Radio Styles */
    .accordion-button {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }
    .accordion-button:not(.collapsed) {
        color: #ffffff;
        background-color: #e7f1ff;
    }
    .accordion-validation-tick {
        transition: opacity 0.3s ease-in-out;
    }
    .form-check-input[type=radio] {
        display: none; /* Hide original radio */
    }
    .form-check-label.shipping-option, .form-check-label.payment-option {
        display: block;
        border: 1px solid #dee2e6;
        border-radius: .375rem;
        padding: 1rem;
        cursor: pointer;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }
    .form-check-input[type=radio]:checked + .form-check-label {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, .25);
        background-color: #f8f9fa;
    }
    
    /* Attractive Modal Styles */
    .modal-content {
        border-radius: 15px;
        border: none;
    }
    .modal-header {
        background: linear-gradient(45deg, var(--bs-primary), var(--bs-secondary));
        color: white;
        border-bottom: none;
    }
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    #paymentModalBody {
        background-color: #f8f9fa;
    }
    .payment-logo {
        max-height: 40px;
        margin-bottom: 1rem;
    }
</style>
@endpush

@section('content')
<div class="container checkout-container">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Checkout</h1>
        <p class="lead text-muted">Selesaikan pesanan Anda dalam beberapa langkah mudah.</p>
    </div>

    <form id="checkout-form"> {{-- Removed action and method, will be handled by JS --}}
        @csrf

        <div class="row g-5">
            <!-- Left Column: Accordion for Checkout Steps -->
            <div class="col-lg-7">
                <div class="accordion" id="checkoutAccordion">
                    
                    <!-- Step 1: Detail Pengiriman -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <div class="flex-grow-1"><span class="badge bg-primary rounded-pill me-2">1</span> Detail Pengiriman</div>
                                <span class="accordion-validation-tick me-2" id="tick-step1"></span>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#checkoutAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-6"><label for="name" class="form-label">Nama Lengkap</label><input type="text" class="form-control" id="name" name="customer_name" value="{{ $user->name }}" readonly required></div>
                                    <div class="col-md-6"><label for="phone" class="form-label">Nomor Telepon</label><input type="tel" class="form-control" id="phone" name="customer_phone" required></div>
                                    <div class="col-md-6"><label for="province" class="form-label">Provinsi</label><select class="form-select" id="province" name="province" required><option selected disabled value="">Pilih Provinsi...</option></select></div>
                                    <div class="col-md-6"><label for="city" class="form-label">Kota/Kabupaten</label><select class="form-select" id="city" name="city" required disabled><option selected disabled value="">Pilih Kota/Kabupaten...</option></select></div>
                                    <div class="col-md-6"><label for="subdistrict" class="form-label">Kecamatan</label><select class="form-select" id="subdistrict" name="subdistrict" required disabled><option selected disabled value="">Pilih Kecamatan...</option></select></div>
                                    <div class="col-md-6"><label for="village" class="form-label">Desa/Kelurahan</label><select class="form-select" id="village" name="village" required disabled><option selected disabled value="">Pilih Desa/Kelurahan...</option></select></div>
                                    <div class="col-12"><label for="address" class="form-label">Alamat Lengkap</label><textarea class="form-control" id="address" name="customer_address" rows="2" placeholder="Contoh: Jln. Kemerdekaan No. 17, RT 01/RW 02, (Patokan: Sebelah Kantor Pos)" required></textarea></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Metode Pengiriman -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <div class="flex-grow-1"><span class="badge bg-primary rounded-pill me-2">2</span> Metode Pengiriman</div>
                                <span class="accordion-validation-tick me-2" id="tick-step2"></span>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#checkoutAccordion">
                            <div class="accordion-body">
                                <div id="shipping-options-content">
                                    <p class="text-muted">Pilih lokasi Anda untuk melihat opsi pengiriman.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Metode Pembayaran -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <div class="flex-grow-1"><span class="badge bg-primary rounded-pill me-2">3</span> Metode Pembayaran</div>
                                <span class="accordion-validation-tick me-2" id="tick-step3"></span>
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#checkoutAccordion">
                            <div class="accordion-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="cod">
                                    <label class="form-check-label payment-option" for="payment_cod">
                                        <strong class="d-block"><i class="bi bi-truck me-2"></i>Cash on Delivery (COD)</strong>
                                        <small class="text-muted">Hanya tersedia untuk wilayah Banjarnegara & Wonosobo.</small>
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_dana" value="dana" checked>
                                    <label class="form-check-label payment-option" for="payment_dana"><strong class="d-block"><i class="bi bi-wallet-fill me-2"></i>DANA</strong></label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_qris" value="qris">
                                    <label class="form-check-label payment-option" for="payment_qris"><strong class="d-block"><i class="bi bi-qr-code me-2"></i>QRIS</strong></label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_shopeepay" value="shopeepay">
                                    <label class="form-check-label payment-option" for="payment_shopeepay"><strong class="d-block"><i class="bi bi-bag-heart-fill me-2"></i>ShopeePay</strong></label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_bri" value="bri">
                                    <label class="form-check-label payment-option" for="payment_bri"><strong class="d-block"><i class="bi bi-credit-card-fill me-2"></i>ATM BRI</strong></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="col-lg-5">
                <div class="order-summary-card shadow-sm">
                    <h3>Ringkasan Pesanan</h3>
                    @foreach($cartItems as $id => $item)
                    <div class="product-summary mb-4">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}">
                        <div>
                            <h5 class="mb-0">{{ $item['name'] }}</h5>
                            <p class="text-muted mb-0">Jumlah: {{ $item['quantity'] }}</p>
                        </div>
                    </div>
                    @endforeach
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span id="subtotal-price" data-price="{{ $totalPrice }}">{{ format_rupiah($totalPrice) }}</span>
                    </div>
                    <div class="summary-item">
                        <span>Biaya Pengiriman</span>
                        <span id="shipping-cost-display">-</span>
                    </div>
                    <div class="summary-item total">
                        <span>Total</span>
                        <span id="total-price-display">{{ format_rupiah($totalPrice) }}</span>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="button" id="create-order-btn" class="btn btn-primary btn-lg fw-bold">Buat Pesanan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="paymentModalLabel">Pindai untuk Membayar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center p-4" id="paymentModalBody">
            <!-- Payment details will be injected here -->
          </div>
          <div class="modal-footer justify-content-between border-top-0">
             <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
             <button type="button" id="confirm-payment-btn" class="btn btn-primary">Saya Sudah Bayar</button>
          </div>
        </div>
      </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- DATA --- 
    const locations = @json($locations);
    const paymentDetails = {
        dana: { 
            type: 'qr', 
            content: 'https://placehold.co/250x250/0083C9/FFFFFF?text=DANA', 
            number: '0812-3456-7890',
            name: 'a/n John Doe',
            logo: 'https://placehold.co/100x40/0083C9/FFFFFF?text=DANA'
        },
        qris: { 
            type: 'qr', 
            content: 'https://placehold.co/250x250/000000/FFFFFF?text=QRIS', 
            number: 'Cukup pindai QR code di atas',
            name: 'Krips Website',
            logo: 'https://placehold.co/100x40/000000/FFFFFF?text=QRIS'
        },
        shopeepay: { 
            type: 'qr', 
            content: 'https://placehold.co/250x250/EE4D2D/FFFFFF?text=ShopeePay', 
            number: '0898-7654-3210',
            name: 'a/n Jane Doe',
            logo: 'https://placehold.co/100x40/EE4D2D/FFFFFF?text=ShopeePay'
        },
        bri: { 
            type: 'rekening', 
            content: '1234-5678-9012-3456', 
            title: 'Nomor Rekening BRI',
            name: 'a/n Krips Website',
            logo: 'https://placehold.co/100x40/00529B/FFFFFF?text=BRI'
        }
    };

    // --- ELEMENTS ---
    const checkoutForm = document.getElementById('checkout-form');
    const formInputs = {
        name: document.getElementById('name'),
        phone: document.getElementById('phone'),
        province: document.getElementById('province'),
        city: document.getElementById('city'),
        subdistrict: document.getElementById('subdistrict'),
        village: document.getElementById('village'),
        address: document.getElementById('address')
    };
    const shippingOptionsContent = document.getElementById('shipping-options-content');
    const subtotalPriceEl = document.getElementById('subtotal-price');
    const shippingCostEl = document.getElementById('shipping-cost-display');
    const totalPriceEl = document.getElementById('total-price-display');
    const codOptionContainer = document.getElementById('payment_cod').closest('.form-check');
    const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    const createOrderBtn = document.getElementById('create-order-btn');
    const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    const paymentModalBody = document.getElementById('paymentModalBody');
    const paymentModalLabel = document.getElementById('paymentModalLabel');
    const confirmPaymentBtn = document.getElementById('confirm-payment-btn');
    const ticks = {
        step1: document.getElementById('tick-step1'),
        step2: document.getElementById('tick-step2'),
        step3: document.getElementById('tick-step3')
    };

    const validationState = { step1: false, step2: false, step3: false };
    let paymentMethodInteracted = false; // Flag for payment method interaction
    const checkmarkHTML = '<i class="bi bi-check-circle-fill text-success fs-5"></i>';

    // --- VALIDATION & UI ---
    function validateStep1() {
        const allFilled = Object.values(formInputs).every(input => input.value.trim() !== '');
        validationState.step1 = allFilled;
    }

    function validateStep2() {
        const shippingOption = document.querySelector('input[name="shipping_option"]:checked');
        validationState.step2 = shippingOption !== null;
    }

    function validateStep3() {
        const paymentOption = document.querySelector('input[name="payment_method"]:checked');
        validationState.step3 = paymentOption !== null && paymentMethodInteracted;
    }

    function runValidation() {
        validateStep1();
        validateStep2();
        validateStep3();

        ticks.step1.innerHTML = validationState.step1 ? checkmarkHTML : '';
        ticks.step2.innerHTML = validationState.step2 ? checkmarkHTML : '';
        ticks.step3.innerHTML = validationState.step3 ? checkmarkHTML : '';
    }

    // --- HELPER FUNCTIONS ---
    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function updateTotal(shippingCost = 0) {
        const subtotal = parseFloat(subtotalPriceEl.dataset.price);
        const total = subtotal + shippingCost;
        shippingCostEl.textContent = shippingCost > 0 ? formatRupiah(shippingCost) : '-';
        totalPriceEl.textContent = formatRupiah(total);
        runValidation(); // Re-validate when total changes
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = `<option selected disabled value="">${placeholder}</option>`;
        select.disabled = true;
    }

    function clearShippingOptions() {
        shippingOptionsContent.innerHTML = '<p class="text-muted">Pilih lokasi Anda untuk melihat opsi pengiriman.</p>';
        updateTotal(0);
    }

    function updatePaymentOptions() {
        const selectedCity = formInputs.city.value;
        const codRadio = document.getElementById('payment_cod');

        if (selectedCity === 'Banjarnegara' || selectedCity === 'Wonosobo') {
            codOptionContainer.style.display = 'block';
        } else {
            codOptionContainer.style.display = 'none';
            if (codRadio.checked) {
                codRadio.checked = false;
                document.getElementById('payment_dana').checked = true;
            }
        }
        runValidation();
    }

    function generatePaymentDetails(selectedValue) {
        paymentModalBody.innerHTML = '';
        const detail = paymentDetails[selectedValue];
        if (detail) {
            let html = '';
            if (detail.type === 'qr') {
                paymentModalLabel.textContent = 'Pindai QR untuk Membayar';
                html = `
                    <img src="${detail.logo}" alt="${selectedValue} Logo" class="payment-logo">
                    <p class="mb-2">Silakan pindai kode QR di bawah ini menggunakan aplikasi <strong>${selectedValue.charAt(0).toUpperCase() + selectedValue.slice(1)}</strong>:</p>
                    <img src="${detail.content}" alt="QR Code Pembayaran" class="img-fluid rounded mb-3" style="max-width: 250px;">
                    <div class="bg-white p-2 rounded">
                        <h5 class="fw-bold text-primary user-select-all">${detail.number}</h5>
                        <p class="text-muted mb-0">${detail.name}</p>
                    </div>
                `;
            } else if (detail.type === 'rekening') {
                paymentModalLabel.textContent = 'Detail Transfer Bank';
                html = `
                    <img src="${detail.logo}" alt="${selectedValue} Logo" class="payment-logo">
                    <p class="fw-bold mb-2">${detail.title}:</p>
                    <div class="bg-white p-3 rounded mb-3">
                        <h4 class="fw-bold text-primary user-select-all">${detail.content}</h4>
                    </div>
                    <p class="text-muted mb-0">${detail.name}</p>
                `;
            }
            paymentModalBody.innerHTML = html;
        }
    }

    // --- INITIALIZATION ---
    function initializeProvinces() {
        for (const provinceName in locations) {
            const option = new Option(provinceName, provinceName);
            formInputs.province.add(option);
        }
    }

    // --- EVENT LISTENERS ---
    createOrderBtn.addEventListener('click', function(event) {
        event.preventDefault();
        runValidation(); // Final validation check
        if (!validationState.step1 || !validationState.step2 || !validationState.step3) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Harap lengkapi semua detail pengiriman, metode pengiriman, dan metode pembayaran terlebih dahulu!',
            });
            return;
        }
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        generatePaymentDetails(selectedPaymentMethod);
        paymentModal.show();
    });

    confirmPaymentBtn.addEventListener('click', function() {
        paymentModal.hide();
        
        // Show loading alert
        Swal.fire({
            title: 'Memproses Pesanan...',
            text: 'Mohon tunggu sebentar.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const formData = new FormData(checkoutForm);
        
        fetch('{{ route("checkout.place-order") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pesanan Anda telah diterima dan akan segera diproses.',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = data.redirect_url;
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat memproses pesanan Anda.'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan jaringan. Silakan coba lagi.'
            });
        });
    });

    // Add listeners to all form inputs to trigger validation
    Object.values(formInputs).forEach(input => {
        input.addEventListener('change', runValidation);
    });
    paymentMethodRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            paymentMethodInteracted = true;
            runValidation();
        });
    });

    // Specific listeners from original logic
    formInputs.village.addEventListener('change', function() {
        const selectedProvince = formInputs.province.value;
        const selectedCity = formInputs.city.value;
        const selectedSubdistrict = formInputs.subdistrict.value;
        const selectedVillage = this.value;
        clearShippingOptions();

        if (selectedVillage) {
            const costs = locations[selectedProvince].cities[selectedCity].subdistricts[selectedSubdistrict].villages[selectedVillage].shipping_costs;
            let html = '';
            Object.keys(costs).forEach((courier, index) => {
                const costData = costs[courier];
                const uniqueId = `${courier}-${index}`;
                html += `
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="shipping_option" id="shipping-${uniqueId}" value="${courier}" data-cost="${costData.price}">
                        <label class="form-check-label shipping-option" for="shipping-${uniqueId}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="d-block">${courier.toUpperCase()}</strong>
                                    <small class="text-muted">Estimasi tiba: ${costData.eta}</small>
                                </div>
                                <strong class="text-primary fs-5">${formatRupiah(costData.price)}</strong>
                            </div>
                        </label>
                    </div>
                `;
            });
            shippingOptionsContent.innerHTML = html;

            document.querySelectorAll('input[name="shipping_option"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const shippingCost = parseFloat(this.dataset.cost);
                    updateTotal(shippingCost);
                });
            });
        }
    });
    
    formInputs.province.addEventListener('change', function() {
        const selectedProvince = this.value;
        resetSelect(formInputs.city, 'Pilih Kota/Kabupaten...');
        resetSelect(formInputs.subdistrict, 'Pilih Kecamatan...');
        resetSelect(formInputs.village, 'Pilih Desa/Kelurahan...');
        clearShippingOptions();
        updatePaymentOptions();

        if (selectedProvince && locations[selectedProvince]) {
            const cities = locations[selectedProvince].cities;
            formInputs.city.disabled = false;
            for (const cityName in cities) {
                const option = new Option(cityName, cityName);
                formInputs.city.add(option);
            }
        }
    });

    formInputs.city.addEventListener('change', function() {
        const selectedProvince = formInputs.province.value;
        const selectedCity = this.value;
        resetSelect(formInputs.subdistrict, 'Pilih Kecamatan...');
        resetSelect(formInputs.village, 'Pilih Desa/Kelurahan...');
        clearShippingOptions();
        updatePaymentOptions();

        if (selectedCity && locations[selectedProvince]?.cities[selectedCity]) {
            const subdistricts = locations[selectedProvince].cities[selectedCity].subdistricts;
            formInputs.subdistrict.disabled = false;
            for (const subdistrictName in subdistricts) {
                const option = new Option(subdistrictName, subdistrictName);
                formInputs.subdistrict.add(option);
            }
        }
    });

    formInputs.subdistrict.addEventListener('change', function() {
        const selectedProvince = formInputs.province.value;
        const selectedCity = formInputs.city.value;
        const selectedSubdistrict = this.value;
        resetSelect(formInputs.village, 'Pilih Desa/Kelurahan...');
        clearShippingOptions();

        if (selectedSubdistrict && locations[selectedProvince]?.cities[selectedCity]?.subdistricts[selectedSubdistrict]) {
            const villages = locations[selectedProvince].cities[selectedCity].subdistricts[selectedSubdistrict].villages;
            formInputs.village.disabled = false;
            for (const villageName in villages) {
                const option = new Option(villageName, villageName);
                formInputs.village.add(option);
            }
        }
    });

    // --- START ---
    initializeProvinces();
    runValidation(); // Initial validation check on page load
});
</script>
@endpush
