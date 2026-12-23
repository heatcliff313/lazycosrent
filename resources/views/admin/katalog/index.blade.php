@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Manajemen Kostum</h3>
        <p class="text-muted">Kelola data kostum yang tersedia</p>
    </div>

    <a href="{{ route('admin.katalog.create') }}" class="btn btn-danger card card-stat p-3" style="background-color: #e83e8c; color: white;">
        + Tambah Kostum
    </a>
</div>

<div class="card shadow-sm p-4">

    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Foto</th>
                <th>Nama Kostum</th>
                <th>Kategori</th>
                <th>Ukuran</th>
                <th>Harga/Hari</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($katalog as $item)
            <tr>

                <td>
                    <img src="{{ asset('storage/'.$item->gambar) }}"
                         width="60"
                         class="rounded">
                </td>

                <td>{{ $item->nama }}</td>

                <td>{{ $item->kategori }}</td>

                <td>
                    @if(is_array($item->ukuran))
                        {{ implode(', ', $item->ukuran) }}
                    @else
                        {{ $item->ukuran }}
                    @endif
                </td>

                <td class="text-danger fw-bold">
                    Rp {{ number_format($item->harga,0,',','.') }}
                </td>

                <td>
                    {{ $item->deskripsi }}
                </td>

                <td>
                    <!-- <a href="{{ route('admin.katalog.edit',$item->id) }}" 
                       class="text-primary me-2">
                        <i class="bi bi-pencil-square"></i>
                    </a> -->
                    <form action="{{ route('admin.katalog.edit',$item->id) }}"
                          
                          class="d-inline">

                        <button class="btn btn-primary border-1">
                          <i class="bi bi-pencil-square"></i> 
                            <!-- ubah jadi icon -->
                        </button>
                    </form>

                    <form action="{{ route('admin.katalog.destroy',$item->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger border-1">
                          <i class="bi bi-trash3"></i>
                            <!-- ubah jadi icon -->
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

    {{ $katalog->links('pagination::bootstrap-5') }}

</div>

@endsection