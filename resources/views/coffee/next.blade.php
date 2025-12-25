@extends('layouts.app')

@section('content')
<div class="card shadow-lg border-0">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">
            <i class="bi bi-cup-hot-fill"></i> Detail Coffee Shop
        </h5>
    </div>

    <div class="card-body">

        <!-- NAMA -->
        <h3 class="fw-bold">{{ $coffee->nama }}</h3>

        <!-- ALAMAT -->
        <p class="text-muted">
            <i class="bi bi-geo-alt-fill text-danger"></i>
            {{ $coffee->alamat }}
        </p>

        <!-- RATING (STATIC) -->
        <div class="text-warning mb-3">
            ★★★★☆ <span class="text-muted">(4.5)</span>
        </div>

        <!-- GOOGLE MAPS -->
        <div class="mb-4">
            <h6><i class="bi bi-map-fill"></i> Lokasi di Google Maps</h6>

            <iframe
                width="100%"
                height="350"
                frameborder="0"
                style="border-radius:10px;"
                src="https://www.google.com/maps?q={{ urlencode($coffee->alamat) }}&output=embed"
                allowfullscreen>
            </iframe>
        </div>

        <!-- TOMBOL -->
        <div class="d-flex gap-2">
            <!-- BUKA GOOGLE MAPS -->
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($coffee->alamat) }}"
               target="_blank"
               class="btn btn-success">
                <i class="bi bi-geo"></i> Buka di Google Maps
            </a>

            <!-- KEMBALI -->
            <a href="{{ route('coffee.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

    </div>
</div>
@endsection
