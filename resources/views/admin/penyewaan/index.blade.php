@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="fw-bold mb-4">Manajemen Penyewaan</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kostum</th>
                        <th>Pelanggan</th>
                        <th>Periode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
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

                        <td>
                            <button class="btn btn-sm btn-outline-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#detailModal{{ $booking->id }}">
                                Detail
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{ $bookings->links('pagination::bootstrap-5') }}

        </div>
    </div>
</div>

{{-- MODAL DETAIL --}}
@foreach($bookings as $booking)
<div class="modal fade" id="detailModal{{ $booking->id }}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex mb-3">
                    <img src="{{ asset('storage/'.$booking->katalog->gambar) }}"
                         width="180"
                         class="rounded me-3">

                    <div>
                        <h5>{{ $booking->katalog->nama }}</h5>
                        <p>ID: #{{ $booking->id }}</p>
                        <p>Pelanggan: {{ $booking->user->name }}</p>
                        <p>Email: {{ $booking->user->email }}</p>   
                        <p>No. Telepon: {{ $booking->user->phone }}</p>
                    </div>
                </div>

                <hr>

                <h6>Informasi Sewa</h6>
                <p>
                    {{ $booking->tanggal_mulai->format('Y-m-d') }}
                    s/d
                    {{ $booking->tanggal_selesai->format('Y-m-d') }}
                </p>
                <p>Durasi: {{ $booking->durasi }} hari</p>
                <p>Ukuran: {{ $booking->ukuran ?? '-' }}</p>
                <hr>
                
                <h6>Total</h6>
                <h5 class="text-danger">
                    Rp {{ number_format($booking->total_biaya,0,',','.') }}
                </h5>

                <div class="mt-3">
                    <strong>Bukti Pembayaran:</strong><br>
                    @if($booking->bukti_pembayaran)
                        @php
                            $proofUrl = route('admin.penyewaan.bukti', $booking);
                            $proofExt = strtolower(pathinfo($booking->bukti_pembayaran, PATHINFO_EXTENSION));
                        @endphp
                        @if($proofExt === 'pdf')
                            <div class="mb-2">
                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger">
                                    Buka Bukti Pembayaran (PDF)
                                </a>
                            </div>
                            <iframe src="{{ $proofUrl }}" loading="lazy" class="w-100 rounded border" style="height:420px;" title="Bukti Pembayaran"></iframe>
                        @else
                            <img src="{{ $proofUrl }}"
                                 width="280"
                                 loading="lazy"
                                 class="img-fluid rounded mt-2"
                                 alt="Bukti Pembayaran">
                        @endif
                    @else
                        <p class="text-muted">Tidak ada bukti pembayaran.</p>
                    @endif
                </div>

            </div>

            @if($booking->status == 'menunggu')
            <div class="modal-footer">

                <form action="{{ route('admin.penyewaan.approve',$booking->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success">
                        Konfirmasi
                    </button>
                </form>

                <form action="{{ route('admin.penyewaan.reject',$booking->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-danger">
                        Tolak
                    </button>
                </form>

            </div>
            @endif

        </div>
    </div>
</div>
@endforeach

@endsection