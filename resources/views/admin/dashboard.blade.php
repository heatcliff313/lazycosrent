@extends('admin.layouts.app')

@section('content')

<h2 class="mb-1">Dashboard Admin</h2>
<p class="text-muted mb-4">Ringkasan sistem penyewaan kostum</p>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stat p-3" style="background-color: #e83e8c; color: white;">
            <h6>Total Kostum</h6>
            <h3>{{ $totalkostum }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat p-3" style="background-color: #e83e8c; color: white;">
            <h6>Total Penyewaan</h6>
            <h3>{{ $totalpenyewaan }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat p-3" style="background-color: #e83e8c; color: white;">
            <h6>Menunggu Konfirmasi</h6>
            <h3>{{ $penyewaanmenunggu }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat p-3" style="background-color: #e83e8c; color: white;">
            <h6>Penyewaan Ditolak</h6>
            <h3>{{ $penyewaanditolak }}</h3>
        </div>
    </div>
</div>

<div class="card p-4 mb-4">
    <h5>Penyewaan Terbaru</h5>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kostum</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>

                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/'.$booking->katalog->gambar) }}"
                                     width="50"
                                     class="rounded me-2">
                                {{ $booking->katalog->nama }}
                            </div>
                        </td>

                        <td>{{ $booking->user->name }}</td>

                        <td>
                            {{ $booking->tanggal_mulai->format('Y-m-d') }} <br>
                            s/d {{ $booking->tanggal_selesai->format('Y-m-d') }}
                        </td>

                        <td class="text-danger fw-bold">
                            Rp {{ number_format($booking->total_biaya,0,',','.') }}
                        </td>

                        <td>
                            @if($booking->status == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($booking->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>

                       
                    </tr>
                @endforeach
                </tbody>
    </table>
    {{ $bookings->links('pagination::bootstrap-5') }}
</div>

@endsection