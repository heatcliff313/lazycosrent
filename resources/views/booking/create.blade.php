@extends('layouts.app')

@section('content')

<div class="container my-5">

    <a href="{{ url()->previous() }}" class="text-decoration-none text-muted">
        ← Kembali
    </a>

    <h3 class="fw-bold mt-3 mb-4">Form Booking Kostum</h3>

    <div class="row">

        <!-- LEFT SIDE -->
        <div class="col-md-8">
            
             <form id="bookingForm"
                action="{{ route('booking.store', $katalog->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <!-- Informasi Kostum -->
                <div class="card shadow-sm p-4 mb-4">

                    <h5 class="fw-bold mb-3">Informasi Kostum</h5>

                    <div class="d-flex align-items-center">

                        <img src="{{ asset('storage/'.$katalog->gambar) }}"
                             width="100"
                             class="rounded me-3">

                        <div>
                            <h6 class="fw-bold mb-1">{{ $katalog->nama }}</h6>
                            <small class="text-muted">{{ $katalog->kategori }}</small>

                            <div class="text-danger fw-bold mt-2">
                                Rp {{ number_format($katalog->harga,0,',','.') }} / hari
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Periode -->
                <div class="card shadow-sm p-4 mb-4">

                    <h5 class="fw-bold mb-3">Periode Sewa</h5>

                    <div class="row">

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Mulai *</label>
                            <input  type="text" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Selesai *</label>
                            <input  type="text" id="tanggal_selesai" name="tanggal_selesai" class="form-control" required>
                        </div>

                    </div>

                </div>

                <!-- Upload -->
                <div class="card shadow-sm p-4">

                    <h5 class="fw-bold mb-3">Upload Bukti Pembayaran</h5>

                    <input type="file"
                           name="bukti_pembayaran"
                           class="form-control"
                           required>

                    <div class="alert alert-info mt-3">
                        <strong>Informasi Pembayaran:</strong><br>
                        Bank: BCA<br>
                        No. Rekening: 1234567890<br>
                        Atas Nama: Lazy Cosrent
                    </div>

                </div>

            

        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-4">

            <div class="card shadow-sm p-4 sticky-top" style="top:100px;">

                <h5 class="fw-bold mb-3">Ringkasan Biaya</h5>

                <div class="d-flex justify-content-between">
                    <span>Harga per hari</span>
                    <span>Rp {{ number_format($katalog->harga,0,',','.') }}</span>
                </div>

                <div class="d-flex justify-content-between mt-2">
                    <span>Durasi</span>
                    <span id="durasi">-</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between fw-bold text-danger">
                    <span>Total Biaya</span>
                    <span id="total">
                        Rp {{ number_format($katalog->harga,0,',','.') }}
                    </span>
                </div>
         
                <button type="submit"
                        form="bookingForm"
                        class="btn btn-danger w-100 mt-3">
                    Konfirmasi Booking
                </button>
            </form>
            </div>

        </div>

    </div>

</div>

<script>
    const harga = {{ $katalog->harga }};
    const mulai = document.getElementById('tanggal_mulai');
    const selesai = document.getElementById('tanggal_selesai');

    function hitungTotal() {
        if (mulai.value && selesai.value) {
            const t1 = new Date(mulai.value);
            const t2 = new Date(selesai.value);

            const selisih = (t2 - t1) / (1000 * 60 * 60 * 24) + 1;

            if (selisih > 0) {
                document.getElementById('durasi').innerText = selisih + ' hari';

                const total = selisih * harga;

                document.getElementById('total').innerText =
                    'Rp ' + total.toLocaleString('id-ID');
            }
        }
    }

    mulai.addEventListener('change', hitungTotal);
    selesai.addEventListener('change', hitungTotal);

    fetch("{{ url('/booking/'.$katalog->id.'/blocked-dates') }}")
    .then(response => response.json())
    .then(blockedDates => {

        flatpickr("#tanggal_mulai", {
            minDate: "{{ now()->format('Y-m-d') }}",
            disable: blockedDates,
            dateFormat: "Y-m-d"
        });

        flatpickr("#tanggal_selesai", {
            minDate: "{{ now()->format('Y-m-d') }}",
            disable: blockedDates,
            dateFormat: "Y-m-d"
        });

    });
</script>

@endsection