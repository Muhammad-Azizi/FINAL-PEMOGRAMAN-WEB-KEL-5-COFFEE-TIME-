<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Coffee Shop App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('coffee.index') }}">
            ☕ Coffee Shop
        </a>

        <div class="ms-auto d-flex align-items-center">
            @auth
                <!-- Icon Profil -->
                <a href="{{ route('profile.show') }}"
                   class="text-white me-3 text-decoration-none">
                    <i class="bi bi-person-circle fs-4"></i>
                </a>

                <!-- Nama User -->
                <span class="text-white me-3">
                    {{ auth()->user()->name }}
                </span>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container my-5">
    @yield('content')
</div>

<!-- Bootstrap JS (WAJIB UNTUK MODAL) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
