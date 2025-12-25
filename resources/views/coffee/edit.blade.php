@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-gradient text-white">
            ✏️ Edit Coffee Shop
        </div>

        <div class="card-body">
            <form action="{{ route('coffee.update', $coffee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label">Nama Coffee</label>
                    <input type="text"
                           name="nama"
                           value="{{ $coffee->nama }}"
                           class="form-control"
                           required>
                </div>

                <!-- ALAMAT -->
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              required>{{ $coffee->alamat }}</textarea>
                </div>

                <!-- LATITUDE -->
                <div class="mb-3">
                    <label class="form-label">Latitude</label>
                    <input type="text"
                           name="latitude"
                           value="{{ $coffee->latitude }}"
                           class="form-control"
                           required>
                </div>

                <!-- LONGITUDE -->
                <div class="mb-3">
                    <label class="form-label">Longitude</label>
                    <input type="text"
                           name="longitude"
                           value="{{ $coffee->longitude }}"
                           class="form-control"
                           required>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-warning">
                        <i class="bi bi-arrow-repeat"></i> Update
                    </button>

                    <a href="{{ route('coffee.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
