@extends('layouts.app')

@section('content')
<style>
    .profile-bg {
        background: linear-gradient(135deg, #4b2c20, #7a4a2e);
        border-radius: 20px;
        padding: 30px;
        color: #fff;
    }

    .profile-card {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 10px 35px rgba(0,0,0,.3);
    }

    .avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #ffd9b3;
        object-fit: cover;
    }

    .stat-box {
        background: rgba(255,255,255,0.2);
        border-radius: 14px;
        padding: 15px;
        text-align: center;
    }

    .btn-coffee {
        background: linear-gradient(135deg, #c79052, #8b5e34);
        border: none;
        border-radius: 12px;
        color: white;
        padding: 10px 18px;
        font-weight: 600;
    }

    .btn-coffee:hover {
        opacity: 0.9;
    }
</style>

<div class="container">
    <div class="profile-bg shadow-lg">

        <div class="row align-items-center mb-4">
            <div class="col-md-4 text-center">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=8b5e34&color=fff&size=256"
                     class="avatar mb-3"
                     alt="Avatar">

                <h4 class="fw-bold">{{ auth()->user()->name }}</h4>
                <p class="opacity-75">{{ auth()->user()->email }}</p>
            </div>

            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="stat-box">
                            <h5>{{ \App\Models\Coffee::count() }}</h5>
                            <small>Coffee Terdaftar</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box">
                            <h5>4.5 ★</h5>
                            <small>Rating Rata-rata</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box">
                            <h5>{{ auth()->user()->created_at->format('Y') }}</h5>
                            <small>Bergabung</small>
                        </div>
                    </div>
                </div>

                <hr class="border-light my-4">

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('coffee.index') }}" class="btn btn-coffee">
                        <i class="bi bi-cup-hot-fill"></i> Daftar Coffee
                    </a>

                    <!-- ✅ EDIT PROFIL FIX -->
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-light">
                        <i class="bi bi-pencil-square"></i> Edit Profil
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Activity -->
        <div class="profile-card mt-4">
            <h5 class="mb-3">
                <i class="bi bi-clock-history"></i> Aktivitas Terakhir
            </h5>

            <ul class="list-group list-group-flush">
                <li class="list-group-item bg-transparent text-white border-secondary">
                    ☕ Menambahkan coffee baru
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary">
                    ✏️ Mengedit data coffee
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary">
                    ⭐ Memberi rating coffee
                </li>
            </ul>
        </div>

    </div>
</div>
@endsection
