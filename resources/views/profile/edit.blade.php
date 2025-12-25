@extends('layouts.app')

@section('content')
<style>
    .edit-bg {
        background: linear-gradient(135deg, #4b2c20, #7a4a2e);
        border-radius: 22px;
        padding: 35px;
        color: #fff;
    }
    .edit-card {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(14px);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 12px 40px rgba(0,0,0,.35);
    }
    .form-control {
        background: rgba(255,255,255,0.85);
        border-radius: 12px;
        border: none;
        padding: 12px 14px;
    }
    .form-control:focus {
        box-shadow: none;
        outline: 2px solid #c79052;
    }
    .btn-coffee {
        background: linear-gradient(135deg, #c79052, #8b5e34);
        border: none;
        border-radius: 14px;
        color: white;
        padding: 12px 22px;
        font-weight: 600;
    }
    .avatar-edit {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        border: 4px solid #ffd9b3;
    }
</style>

<div class="container">
    <div class="edit-bg shadow-lg">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="text-center mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=8b5e34&color=fff&size=256"
                         class="avatar-edit mb-3">
                    <h4 class="fw-bold">Edit Profil</h4>
                </div>

                <!-- UPDATE PROFILE -->
                <div class="edit-card mb-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label text-white">Nama Lengkap</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control" required>
                        </div>

                        <button class="btn btn-coffee w-100">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- DELETE ACCOUNT -->
                <div class="edit-card border border-danger">
                    <h5 class="text-danger fw-bold mb-3">Zona Berbahaya</h5>

                    <form method="POST" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('DELETE')

                        <input type="password" name="password"
                               class="form-control mb-3"
                               placeholder="Konfirmasi password" required>

                        <button class="btn btn-outline-danger w-100">
                            Hapus Akun Permanen
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
