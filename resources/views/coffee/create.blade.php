@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-coffee text-white">
                <i class="bi bi-plus-circle"></i> Tambah Coffee Shop
            </div>

            <div class="card-body">
                <form action="{{ route('coffee.store') }}" method="POST">
                    @csrf

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label class="form-label">Nama Coffee</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <!-- ALAMAT -->
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>

                    <!-- LATITUDE -->
                    <div class="mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="text"
                               name="latitude"
                               class="form-control"
                               placeholder="-6.200000"
                               required>
                        <small class="text-muted">
                            Ambil dari Google Maps (klik kanan lokasi)
                        </small>
                    </div>

                    <!-- LONGITUDE -->
                    <div class="mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="text"
                               name="longitude"
                               class="form-control"
                               placeholder="106.816666"
                               required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('coffee.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>

                        <button class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
