@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #3e2723, #1b1b1b);
    }
    .login-card {
        backdrop-filter: blur(12px);
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.15);
        color: #fff;
        animation: fadeIn 0.8s ease-in-out;
    }
    .form-control {
        background: rgba(255,255,255,0.15);
        border: none;
        color: #fff;
    }
    .form-control::placeholder {
        color: rgba(255,255,255,0.6);
    }
    .form-control:focus {
        background: rgba(255,255,255,0.2);
        box-shadow: none;
        color: #fff;
    }
    .btn-coffee {
        background: linear-gradient(135deg, #c79081, #dfa579);
        border: none;
        color: #3e2723;
        font-weight: 600;
        border-radius: 30px;
    }
    .btn-coffee:hover {
        opacity: 0.9;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px);}
        to { opacity: 1; transform: translateY(0);}
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height:70vh">
    <div class="col-md-5">
        <div class="card login-card shadow-lg p-4">
            <div class="text-center mb-4">
                <i class="bi bi-cup-hot-fill fs-1 text-warning"></i>
                <h3 class="fw-bold mt-2">Coffee Shop</h3>
                <p class="text-white-50 mb-0">Welcome back, please login</p>
            </div>

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-warning">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                        <input type="email" name="email"
                               class="form-control"
                               placeholder="Email address"
                               required autofocus>
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-warning">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Password"
                               required>
                    </div>
                </div>

                {{-- REMEMBER --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember">
                        <label class="form-check-label text-white-50">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="text-warning text-decoration-none">
                        Forgot password?
                    </a>
                </div>

                {{-- BUTTON --}}
                <div class="d-grid">
                    <button class="btn btn-coffee py-2">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <small class="text-white-50">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="text-warning text-decoration-none">
                        Sign up
                    </a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
