@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold display-4">
            Sewa Kostum Jadi <br>
            <span class="text-danger">Lebih Mudah</span>
        </h1>

        <p class="mt-4 text-muted">
            Temukan kostum impian Anda untuk berbagai acara spesial.
            Proses mudah, harga terjangkau, koleksi lengkap.
        </p>

        <div class="mt-4">
            <a href="{{ route('katalog.public') }}" class="btn btn-pink me-3">Lihat Katalog</a>
        </div>
    </div>
</section>


<!-- FITUR SECTION -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Mengapa Pilih Kami?</h2>
            <p class="text-muted">
                Lazy Cosrent adalah platform penyewaan kostum terpercaya
                dengan berbagai keunggulan
            </p>
        </div>

        <div class="row justify-content-center g-4">

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100">
                    <div class="icon-wrapper">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Koleksi Lengkap</h5>
                    <p class="text-muted">
                        Ratusan pilihan kostum untuk berbagai acara dan tema
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100">
                    <div class="icon-wrapper">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Proses Cepat</h5>
                    <p class="text-muted">
                        Booking mudah dan proses konfirmasi yang cepat
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100">
                    <div class="icon-wrapper">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Terpercaya</h5>
                    <p class="text-muted">
                        Kostum berkualitas dengan harga terjangkau
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100">
                    <div class="icon-wrapper">
                        <i class="bi bi-award"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Pelayanan Terbaik</h5>
                    <p class="text-muted">
                        Customer service siap membantu 24/7
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- <section class="hero text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">
            Siap Menemukan Kostum Impian Anda?
        </h2>
        <p class="mb-4">
            Bergabunglah dengan ribuan pelanggan yang puas menggunakan layanan kami
        </p>
        <a href="#" class="btn btn-pink me-3">Lihat Katalog</a>
    </div>
</section> -->

@endsection