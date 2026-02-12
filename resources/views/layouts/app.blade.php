<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">

    <style>
        body { margin: 0; }
        .nav-user {
            cursor: pointer;
        }
    </style>
</head>

<body>
<div class="d-flex" style="min-height:100vh">

    <!-- SIDEBAR KIRI -->
    <div class="bg-light border-end p-3" style="width:240px">
        <h5 class="fw-bold mb-4">Menu</h5>

        <a href="{{ route('dashboard') }}"
           class="d-flex align-items-center mb-4 text-decoration-none fw-semibold">
            🏠 Dashboard
        </a>

        <small class="text-muted fw-bold">MASTER DATA</small>

        <div class="mt-3 d-grid gap-2">
            <a href="{{ route('kategori.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-tags"></i> Kategori
            </a>

            <a href="{{ route('barang.index') }}" class="btn btn-outline-success">
                <i class="bi bi-box-seam"></i> Rak
            </a>

            <a href="{{ route('genre.index') }}" class="btn btn-outline-warning">
                <i class="bi bi-collection"></i> Genre
            </a>

            <a href="{{ route('buku.index') }}" class="btn btn-outline-danger">
                <i class="bi bi-book"></i> Buku
            </a>
        </div>
    </div>

    <!-- KANAN -->
    <div class="flex-fill d-flex flex-column">

        <!-- TOP NAVBAR -->
        <div class="d-flex justify-content-end align-items-center border-bottom px-4 py-2 bg-white">

            <!-- DROPDOWN USER -->
            @auth
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li>
                            <span class="dropdown-item-text">
                                <strong>{{ auth()->user()->name }}</strong>
                            </span>
                        </li>
                        <li>
                            <span class="dropdown-item-text text-muted">
                                {{ auth()->user()->email }}
                            </span>
                        </li>
                        <li>
                            <span class="dropdown-item-text">
                                Role: {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
            @endauth


        </div>

        <!-- KONTEN -->
        <div class="flex-fill p-4 bg-light">
            @yield('content')
        </div>

    </div>
</div>

<!-- Bootstrap JS (WAJIB biar dropdown jalan) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>