@extends('layouts.app')

@section('content')
<div class="card shadow-lg border-0">
    <div class="card-header bg-coffee text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-cup-hot-fill"></i> Daftar Coffee Shop
        </h5>
        <a href="{{ route('coffee.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Coffee
        </a>
    </div>

    <div class="card-body">

        <!-- SEARCH BAR -->
        <form method="GET" action="{{ route('coffee.index') }}" class="mb-3">
            <div class="input-group">
                <span class="input-group-text bg-dark text-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text"
                       name="search"
                       value="{{ $search ?? '' }}"
                       class="form-control"
                       placeholder="Cari nama atau alamat coffee...">
                <button class="btn btn-dark">Cari</button>
            </div>
        </form>

        <!-- TABEL COFFEE -->
        <table class="table table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coffees as $coffee)
                <tr>
                    <td class="fw-semibold">{{ $coffee->nama }}</td>
                    <td>{{ $coffee->alamat }}</td>
                    <td class="d-flex justify-content-center gap-1">

                        <!-- EDIT -->
                        <a href="{{ route('coffee.edit', $coffee->id) }}"
                           class="btn btn-warning btn-sm"
                           title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <!-- LANJUT (MODAL) -->
                        <button class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#confirmNext{{ $coffee->id }}"
                                title="Lanjutkan">
                            <i class="bi bi-arrow-right-circle"></i>
                        </button>

                        <!-- HAPUS -->
                        <form action="{{ route('coffee.destroy', $coffee->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')"
                                    title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- MODAL KONFIRMASI -->
                <div class="modal fade" id="confirmNext{{ $coffee->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title">
                                    <i class="bi bi-question-circle-fill"></i> Konfirmasi
                                </h5>
                                <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body text-center">
                                <p>
                                    Lanjut ke halaman berikutnya untuk
                                    <strong>{{ $coffee->nama }}</strong>?
                                </p>
                            </div>

                            <div class="modal-footer justify-content-center">
                                <!-- TIDAK -->
                                <button type="button"
                                        class="btn btn-danger"
                                        data-bs-dismiss="modal">
                                    <i class="bi bi-x-circle-fill"></i> Tidak
                                </button>

                                <!-- IYA -->
                                <a href="{{ route('coffee.next', $coffee->id) }}"
                                   class="btn btn-success">
                                    <i class="bi bi-check-circle-fill"></i> Iya
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="3" class="text-muted">Belum ada data coffee</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- ================== WIDGET REKOMENDASI ================== -->
        <hr class="my-4">

        <h5 class="mb-3">
            <i class="bi bi-star-fill text-warning"></i> Rekomendasi Coffee
        </h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
                         class="card-img-top"
                         style="height:180px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">Kopi Kenangan Senja</h5>
                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt-fill"></i>
                            Jl. Sudirman No. 45, Jakarta
                        </p>
                        <p>Kopi dengan suasana nyaman.</p>
                        <div class="text-warning fw-semibold">★★★★☆ (4.5)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085"
                         class="card-img-top"
                         style="height:180px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">MIMITI Coffee & Space | Cafe Bandung</h5>
                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt-fill"></i>
                            Jl. Ciliwung No. 23, Bandung
                        </p>
                        <p>Tempat ngopi modern.</p>
                        <div class="text-warning fw-semibold">★★★★☆ (4.3)</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
