@extends('layouts.app')

@section('content')
<div class="container py-5 text-center my-auto">
    <div class="row justify-content-center">
        <div class="col-md-6 py-5">
            <div class="mb-4">
                <i class="bi bi-wifi-off text-muted" style="font-size: 5rem;"></i>
            </div>
            <h2 class="fw-bold text-dark">Koneksi Internet Terputus</h2>
            <p class="text-muted mt-3">
                Aplikasi Lazy Cosrent membutuhkan koneksi internet untuk memuat data terbaru. Periksa koneksi WiFi atau kuota data Anda lalu coba lagi.
            </p>
            <div class="mt-4">
                <button onclick="window.location.reload();" class="btn btn-pink px-4 py-2">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
