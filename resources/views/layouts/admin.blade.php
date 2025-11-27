<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Krispkuyy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --bs-primary-rgb: 78, 115, 223;
            --bs-secondary-rgb: 133, 135, 150;
            --bs-success-rgb: 28, 200, 138;
            --bs-info-rgb: 54, 185, 204;
            --bs-warning-rgb: 246, 194, 62;
            --bs-danger-rgb: 231, 74, 59;
            --bs-light-rgb: 248, 249, 252;
            --bs-dark-rgb: 90, 92, 105;
        }
        body {
            background-color: #f8f9fc;
        }
        #wrapper {
            display: flex;
        }
        #sidebar-wrapper {
            min-height: 100vh;
            width: 15rem;
            background-color: #212529;
            color: #fff;
            transition: margin .25s ease-out;
        }
        #sidebar-wrapper .sidebar-heading {
            padding: 0.875rem 1.25rem;
            font-size: 1.2rem;
            color: #fff;
            border-bottom: 1px solid #495057;
        }
        #sidebar-wrapper .list-group-item {
            background-color: #212529;
            color: #adb5bd;
            border: none;
            padding: 1rem 1.25rem;
        }
        #sidebar-wrapper .list-group-item:hover {
            background-color: #343a40;
            color: #fff;
        }
        #sidebar-wrapper .list-group-item.active {
            background-color: #0d6efd;
            color: #fff;
        }
        #page-content-wrapper {
            flex-grow: 1;
            min-width: 0;
            width: 100%;
        }
        /* Responsive Sidebar Styles */
        @media (min-width: 992px) {
            #sidebar-wrapper {
                margin-left: 0;
            }
            #page-content-wrapper {
                margin-left: 15rem;
                width: calc(100% - 15rem);
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: -15rem;
            }
            #wrapper.toggled #page-content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                margin-left: -15rem;
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }
            #page-content-wrapper {
                width: 100%;
            }
        }
        .navbar {
            background-color: #fff !important;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, .15)!important;
        }
        .card {
            border: none;
            border-radius: .35rem;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15)!important;
        }
        @media (max-width: 767px) {
            .table-responsive-custom {
                max-height: 400px; /* You can adjust this height */
                overflow-y: auto;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="border-end" id="sidebar-wrapper">
            <div class="sidebar-heading border-bottom">Krispkuyy</div>
            <div class="list-group list-group-flush">
                <div class="sidebar-subheading">Main</div>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt fa-fw me-2"></i>Dashboard</a>
                
                <div class="sidebar-subheading">Content</div>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="fas fa-box fa-fw me-2"></i>Produk</a>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.team.*') ? 'active' : '' }}" href="{{ route('admin.team.index') }}"><i class="fas fa-users fa-fw me-2"></i>Team</a>

                <div class="sidebar-subheading">Sales</div>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="fas fa-shopping-cart fa-fw me-2"></i>Order</a>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.delivery.*') ? 'active' : '' }}" href="{{ route('admin.delivery.index') }}"><i class="fas fa-shipping-fast fa-fw me-2"></i>Pengiriman</a>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.financial-transactions.*') ? 'active' : '' }}" href="{{ route('admin.financial-transactions.index') }}"><i class="fas fa-file-invoice-dollar fa-fw me-2"></i>Laporan Keuangan</a>

                <div class="sidebar-subheading">Users</div>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.index') }}"><i class="fas fa-user-cog fa-fw me-2"></i>My Profile</a>
                <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('admin.user-activity') ? 'active' : '' }}" href="{{ route('admin.user-activity') }}"><i class="fas fa-users fa-fw me-2"></i>Aktivitas Pengguna</a>

                <div class="sidebar-subheading"></div>
                @role('ADMINISTRASI')
                    <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('administration.*') ? 'active' : '' }}" href="{{ route('administration.index') }}"><i class="fas fa-file-invoice-dollar fa-fw me-2"></i>Administration</a>
                @endrole
                @role('OPERATOR')
                    <a class="list-group-item list-group-item-action p-3 {{ request()->routeIs('operator.*') ? 'active' : '' }}" href="{{ route('operator.index') }}"><i class="fas fa-user-cog fa-fw me-2"></i>Operator</a>
                @endrole
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                    <div class="collapse navbar-collapse">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#!">Profile</a>
                                    <div class="dropdown-divider"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a class="dropdown-item" href="{{ route('logout') }}" 
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                                            Logout
                                        </a>
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>

            <main class="p-4">
                @yield('content')
            </main>
        </div>
        <!-- /#page-content-wrapper -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.getElementById('wrapper').classList.toggle('toggled');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
    </script>
    @stack('scripts')
</body>
</html>