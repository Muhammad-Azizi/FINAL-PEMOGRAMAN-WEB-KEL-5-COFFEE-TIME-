<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign Up | Coffee Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4b2c20, #7a4a2e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            padding: 35px;
            width: 100%;
            max-width: 430px;
            color: #fff;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-coffee {
            background: linear-gradient(135deg, #c79052, #8b5e34);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-coffee:hover {
            opacity: 0.9;
        }

        .title {
            font-weight: 700;
            text-align: center;
        }

        .subtitle {
            font-size: 14px;
            text-align: center;
            opacity: 0.85;
        }

        a {
            color: #ffd9b3;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="text-center mb-4">
        <i class="bi bi-cup-hot-fill fs-1"></i>
        <h3 class="title mt-2">Buat Akun Coffee</h3>
        <p class="subtitle">Gabung dan temukan coffee favoritmu ☕</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- NAMA -->
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Masukkan nama"
                   required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="email@example.com"
                   required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 8 karakter"
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password"
                   required>
        </div>

        <!-- BUTTON REGISTER -->
        <button type="submit" class="btn btn-coffee w-100 mb-3">
            <i class="bi bi-person-plus-fill"></i> Daftar
        </button>

        <!-- LINK LOGIN -->
        <div class="text-center">
            <small>Sudah punya akun?</small><br>
            <a href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right"></i> Login sekarang
            </a>
        </div>
    </form>
</div>

</body>
</html>
