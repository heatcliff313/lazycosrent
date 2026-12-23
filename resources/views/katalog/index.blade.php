@extends('layouts.app')

@section('content')

<!-- Header -->
<section class="bg-pink text-white text-center py-4">
    <div class="container">
        <br><br>
        <h2 class="fw-bold">Katalog Kostum</h2>
        <p>Temukan kostum impian Anda dari koleksi kami</p>
    </div>
</section>

<div class="container my-4">

    <!-- Search -->
    <form action="{{ route('katalog.public') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kostum favoritmu...">
            <button class="btn btn-pink" type="submit">
                <i class="bi bi-search me-1"></i> Cari
            </button>
        </div>
    </form>

    <!-- Grid Produk -->
    <div class="row g-3 g-md-4">
        @forelse($katalog as $item)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card shadow-sm h-100 border-0 rounded-3 overflow-hidden">
                <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" style="height: 190px; object-fit: cover;" alt="{{ $item->nama }}">
                <div class="card-body p-2 p-md-3 d-flex flex-column">
                    <small class="text-muted text-uppercase" style="font-size: 0.7rem;">{{ $item->kategori }}</small>
                    <h6 class="fw-semibold text-truncate mb-1 mt-1" title="{{ $item->nama }}">{{ $item->nama }}</h6>
                    <div class="text-pink fw-bold mt-auto pt-2" style="font-size: 0.95rem;">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                        <small class="text-muted fw-normal" style="font-size: 0.75rem;">/hari</small>
                    </div>
                    <a href="{{ route('katalog.show', $item->id) }}" class="btn btn-sm btn-pink w-100 mt-2 rounded-2">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-inbox text-muted fs-1 d-block mb-2"></i>
            <p class="text-muted">Tidak ada kostum ditemukan.</p>
        </div>
        @endforelse
    </div>

    {{ $katalog->links('pagination::bootstrap-5') }}

</div>

@endsection