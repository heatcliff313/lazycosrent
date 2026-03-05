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

    <!-- Search --><form action="{{ route('katalog.public') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kostum...">
            <button class="btn btn-pink" type="submit">Cari</button>
        </div>
        </form>
    

   @forelse($katalog as $item)
  
@empty
    <tr>
        <td colspan="5">Belum ada data</td>
    </tr>
@endforelse

    <!-- Grid Produk -->
    <div class="row g-4">
        @foreach($katalog as $item)
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm h-100">
                <img src="{{ asset('storage/' . $item->gambar) }}" width="200" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-semibold">{{ $item->nama }}</h6>
                    <small class="text-muted">{{ $item->kategori }}</small>
                    <h5 class="text-pink mt-2">
                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        <small class="text-muted">/hari</small>
                    </h5>
                    <a href="{{ route('katalog.show', $item->id) }}" 
   class="btn btn-pink w-100 mt-2">
   Lihat Detail
</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection