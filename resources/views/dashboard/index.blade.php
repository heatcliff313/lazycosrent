@extends('layouts.app')

@section('content')

<!-- Header Dashboard -->
 <br><br>
<section class="dashboard-header text-white py-5">
    <div class="container">
        <h1 class="fw-bold">Dashboard Pelanggan</h1>
        <p class="mb-0">Kelola pesanan dan riwayat penyewaan Anda</p>
    </div>
</section>
<div class="container my-5">
    <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-white p-4" style="background: linear-gradient(135deg,#e83e8c,#ff416c); border-radius:15px;">
                <h5>Total Penyewaan</h5>
                <h2 class="fw-bold">{{ $penyewaanAktifCount }}</h2>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-white p-4" style="background: linear-gradient(135deg,#8e2de2,#c471ed); border-radius:15px;">
                <h5>Menunggu Konfirmasi</h5>
                <h2 class="fw-bold">{{ $menungguKonfirmasi }}</h2>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-white p-4" style="background: linear-gradient(135deg,#ff416c,#ff8c42); border-radius:15px;">
                <h5>Ditolak</h5>
                <h2 class="fw-bold">{{ $ditolak }}</h2>
            </div>
        </div>
    </div>
</div>
<div class="container py-5">

    {{-- ================= PENYEWAAN AKTIF ================= --}}
    <h3 class="fw-bold mb-4">Menunggu Konfirmasi</h3>

    @forelse($penyewaanAktif as $item)
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">

            <div class="row align-items-center">

                {{-- Gambar --}}
                <div class="col-md-2">
                    <img src="{{ asset('storage/'.$item->katalog->gambar) }}"
                         class="img-fluid rounded-3"
                         style="height:120px; object-fit:cover;">
                </div>

                {{-- Detail --}}
                <div class="col-md-6">
                    <h5 class="fw-bold mb-1">
                        {{ $item->katalog->nama }}
                    </h5>

                    <small class="text-muted">
                        ID: R00{{ $item->id }}
                    </small>

                    <div class="mt-2">
                        <small class="text-muted">Tanggal Sewa</small>
                        <div>
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            -
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>

                {{-- Total & Status --}}
                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <span class="badge px-3 py-2 rounded-pill bg-warning text-dark">
                        {{ ucfirst($item->status) }}
                    </span>

                    <div class="mt-3">
                        <small class="text-muted">Total Biaya</small>
                        <h5 class="fw-bold text-pink">
                            Rp {{ number_format($item->total_biaya,0,',','.') }}
                        </h5>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="text-muted">
            Tidak ada penyewaan yang menunggu konfirmasi.
        </div>
    @endforelse
    {{ $penyewaanAktif->links('pagination::bootstrap-5') }}


    {{-- ================= RIWAYAT ================= --}}
    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">
        <h3 class="fw-bold">Riwayat Penyewaan</h3>
        
    </div>

    @forelse($riwayat as $item)
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">

            <div class="row align-items-center">

                <div class="col-md-2">
                    <img src="{{ asset('storage/'.$item->katalog->gambar) }}"
                         class="img-fluid rounded-3"
                         style="height:120px; object-fit:cover;">
                </div>

                <div class="col-md-6">
                    <h5 class="fw-bold mb-1">
                        {{ $item->katalog->nama }}
                    </h5>

                    <small class="text-muted">
                        ID: R00{{ $item->id }}
                    </small>

                    <div class="mt-2">
                        <small class="text-muted">Tanggal Sewa</small>
                        <div>
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            -
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <span class="badge bg-success rounded-pill px-3 py-2">
                       {{ ucfirst($item->status) }}
                    </span>

                    <div class="mt-3">
                        <small class="text-muted">Total Biaya</small>
                        <h5 class="fw-bold">
                            Rp {{ number_format($item->total_biaya,0,',','.') }}
                        </h5>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="text-muted">
            Belum ada riwayat penyewaan.
        </div>
          @endforelse
    {{ $riwayat->links('pagination::bootstrap-5') }}

          {{-- ================= RIWAYAT DITOLAK ================= --}}
    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">
        <h3 class="fw-bold">Riwayat Penyewaan Ditolak</h3>
        
    </div>

    @forelse($penyewaanditolak as $item)
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">

            <div class="row align-items-center">

                <div class="col-md-2">
                    <img src="{{ asset('storage/'.$item->katalog->gambar) }}"
                         class="img-fluid rounded-3"
                         style="height:120px; object-fit:cover;">
                </div>

                <div class="col-md-6">
                    <h5 class="fw-bold mb-1">
                        {{ $item->katalog->nama }}
                    </h5>

                    <small class="text-muted">
                        ID: R00{{ $item->id }}
                    </small>

                    <div class="mt-2">
                        <small class="text-muted">Tanggal Sewa</small>
                        <div>
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            -
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <span class="badge bg-danger rounded-pill px-3 py-2">
                       {{ ucfirst($item->status) }}
                    </span>

                    <div class="mt-3">
                        <small class="text-muted">Total Biaya</small>
                        <h5 class="fw-bold">
                            Rp {{ number_format($item->total_biaya,0,',','.') }}
                        </h5>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="text-muted">
            Belum ada penyewaan yang ditolak.
        </div>
          @endforelse
    {{ $penyewaanditolak->links('pagination::bootstrap-5') }}
</div>
@endsection