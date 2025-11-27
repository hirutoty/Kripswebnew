<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Krispkuyy' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --bs-primary: #6f42c1;
            --bs-secondary: #fd7e14;
            --bs-light: #f8f9fa;
            --bs-dark: #212529;
            --bs-font-sans-serif: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--bs-font-sans-serif);
        }

        .navbar {
            transition: background-color 0.3s ease-in-out;
        }

        .navbar-scrolled {
            background: linear-gradient(45deg, var(--bs-primary), var(--bs-secondary));
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .hero-section {
            background: linear-gradient(45deg, #6f42c1, #fd7e14);
            color: white;
            padding: 100px 0;
        }

        .product-card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .product-card img {
            transition: transform 0.4s ease-in-out;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .product-card:hover img {
            transform: scale(1.1) rotate(-3deg);
        }

        .section-title {
            font-weight: 700;
            color: var(--bs-dark);
        }

        .flow-icon {
            font-size: 3rem;
            color: var(--bs-primary);
        }

        footer h5 {
            border-bottom: 2px solid var(--bs-secondary);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .section-gradient {
            background: linear-gradient(180deg, rgba(255,255,255,1) 0%, var(--bs-light) 100%);
        }

        .btn-gradient-outline {
            border: 2px solid white;
            background-color: transparent;
            color: white;
            transition: all 0.3s ease-in-out;
        }

        .btn-gradient-outline:hover {
            background-color: white;
            color: var(--bs-dark);
        }

        .btn-orange {
            background-color: var(--bs-secondary);
            border-color: var(--bs-secondary);
            color: #fff;
        }

        .btn-orange:hover {
            background-color: #e67312; 
            border-color: #e67312;
            color: #fff;
        }

        /* Larger navbar icons */
        .navbar .nav-item .nav-link .bi {
            font-size: 1.2rem; /* Increased size */
            vertical-align: middle;
        }
        .navbar .nav-item .nav-link {
            display: flex;
            align-items: center;
        }
    </style>
    @stack('styles')
</head>

<body class="antialiased {{ !Request::is('/') ? 'bg-light' : '' }}">

    <nav class="navbar navbar-expand-lg navbar-dark navbar-scrolled sticky-top w-100">
        <div class="container">
            <a class="navbar-brand text-white" href="{{ route('home') }}">Krispkuyy</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('team') }}">Struktur Tim</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            
                            <li class="nav-item ms-3">
                                <a href="{{ route('profile.edit') }}" class="btn btn-outline-light"><i class="bi bi-person-fill me-2"></i>Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white ms-3 position-relative" href="{{ route('notifications.index') }}">
                                    <i class="bi bi-bell-fill"></i>
                                    <span id="notification-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ count(session('notifications', [])) }}
                                        <span class="visually-hidden">notifications</span>
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white ms-1 position-relative" href="{{ route('cart.index') }}">
                                    <i class="bi bi-cart-fill"></i>
                                    <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ count(session('cart', [])) }}
                                        <span class="visually-hidden">items in cart</span>
                                    </span>
                                </a>
                            </li>
                        @else
                            <li class="nav-item ms">
                                <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
                            </li>
                            @if (Route::has('register'))
                            <li class="nav-item ms-2">
                                <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                            </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>About Krispkuyy</h5>
                    <p>{{ setting('footer_about', 'Krispkuyy adalah merek keripik kentang renyah yang hadir dengan berbagai varian rasa unik dan menggugah selera') }}</p>
                </div>
                <div class="col-lg-3 col-md-12 mb-4">
                    <h5>Langganan Newsletter</h5>
                    <p>Dapatkan info terbaru dari kami langsung di email Anda.</p>
                    <form>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Alamat email Anda" aria-label="Alamat email Anda" aria-describedby="button-addon2">
                            <button class="btn btn-primary" type="button" id="button-addon2"><i class="bi bi-send-fill"></i></button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Tautan</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Beranda Halaman</a></li>
                        <li><a href="{{ route('about') }}" class="text-white text-decoration-none">Tentang Kami</a></li>
                        <li><a href="{{ route('team') }}" class="text-white text-decoration-none">Struktur Anggota</a></li>
                        <li><a href="{{ route('team') }}" class="text-white text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-geo-alt-fill me-2"></i> {{ setting('contact_address', 'Jl. Jenderal Sudirman No. 52-53, RT.5/RW.3, Senayan, Kec. Kby. Baru') }}</li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Media Sosial</h5>
                    <ul class="list-unstyled d-flex">
                        <li class="me-3"><a href="#" class="text-white fs-4"><i class="bi bi-tiktok"></i></a></li>
                        <li class="me-3"><a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a></li>
                        <li class="me-3"><a href="#" class="text-white fs-4"><i class="bi bi-whatsapp"></i></a></li>
                        <li class="me-3"><a href="#" class="text-white fs-4"><i class="bi bi-envelope-fill"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center pt-4 border-top border-secondary">
                <p class="mb-0">Copyright &copy; Krispkuyy {{ date('Y') }}</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('latest_notification'))
        <script>
            Swal.fire({
                title: '{{ ucfirst(session('latest_notification.type')) }}!',
                text: '{{ session('latest_notification.message') }}',
                icon: '{{ session('latest_notification.type') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        
    </script>
    @stack('scripts')
</body>

</html>
    </script>
</body>

</html>