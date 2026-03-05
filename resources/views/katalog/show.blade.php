@extends('layouts.app')

@section('content')

<div class="container my-5">

    <!-- Back -->
    <a href="{{ route('katalog.public') }}" class="text-decoration-none text-muted">
        ← Kembali ke Katalog
    </a>

    <div class="row mt-4">

        <!-- Gambar -->
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $katalog->gambar) }}" 
                 class="img-fluid rounded shadow">
        </div>

        <!-- Detail -->
        <div class="col-md-6">

            <!-- <span class="badge bg-success mb-2">
             
            </span> -->

            <h2 class="fw-bold">
                {{ $katalog['nama'] }}
            </h2>

            <p class="text-muted">
                
            </p>

            <!-- Harga -->
            <div class="border rounded p-3 my-3" 
                 style="background-color:#fff0f5;">
                <h3 class="text-pink">
                    Rp {{ number_format($katalog['harga'], 0, ',', '.') }}
                    <small class="text-muted">/hari</small>
                </h3>
            </div>

            <!-- Info -->
            <ul class="list-unstyled">
                <li> <strong>Kategori:</strong> {{ $katalog->kategori }}</li>

                <li> <strong>Ukuran:</strong>
                    @if(is_array($katalog->ukuran))
                        {{ implode(', ', $katalog->ukuran) }}
                    @else
                        {{ $katalog->ukuran }}
                    @endif
                </li>

                <li><strong>Status:</strong> 
                    {{ $katalog->status ?? 'Tersedia' }} untuk disewa
                </li>
            </ul>

            <form action="{{ route('booking.create', $katalog->id) }}" method="GET">
    <button type="submit" class="btn btn-pink w-100 mt-3">
        Booking Sekarang
    </button>
</form>

        </div>
    </div>
<div class="card mt-5 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold">Deskripsi</h5>
            <ul>
                <ul>
@foreach(explode("\n", $katalog->deskripsi) as $item)
    @if(trim($item) != '')
        <li>{{ ltrim($item, '- ') }}</li>
    @endif
@endforeach
</ul>
            </ul>
        </div>
    </div>
    <!-- Syarat -->
    <div class="card mt-5 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold">Syarat & Ketentuan Sewa</h5>
            <ul>
                <li>Minimal masa sewa 1 hari</li>
                <li>Upload bukti pembayaran pada saat melakukan proses booking booking</li>
                <li>Pembayaran melalui transfer bank</li>
                <li>Kostum harus dikembalikan dalam kondisi bersih</li>
                <li>Denda keterlambatan sesuai harga kostum per hari</li>
                <li>Segala bentuk kerusakan merupakan tanggungjawab dari penyewa</li>
                <li>Jika terdapat kerusakan ketika pengembalian, akan dikenakan biaya perbaikan</li>
                <li>Wajib mebawa KTP atau identitas diri lainnya ketika pengambilan kostum</li>
                <li>KTP akan ditahan selama masa penyewaan dan dapat di ambil ketika kotum dikembalikan</li>
            </ul>
        </div>
    </div>

</div>

@endsection