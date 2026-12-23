@extends('admin.layouts.app')

@section('content')
<div class="container">
<h2>Edit Katalog</h2>
<br>
<form action="{{ route('admin.katalog.update', $katalog->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<!-- Nama -->
<input type="text"
       name="nama"
       class="form-control mb-2"
       value="{{ old('nama', $katalog->nama) }}"
       placeholder="Nama Kostum">

<!-- Deskripsi -->
<textarea name="deskripsi"
          class="form-control mb-2"
          style="height:250px;"
          placeholder="Deskripsi">{{ old('deskripsi', $katalog->deskripsi) }}</textarea>

<!-- Harga -->
<input type="number"
       name="harga"
       class="form-control mb-2"
       value="{{ old('harga', $katalog->harga) }}"
       placeholder="Harga"
       min="0">

<!-- Stok -->
<input type="number"
       name="stok"
       class="form-control mb-2"
       value="{{ old('stok', $katalog->stok ?? 1) }}"
       placeholder="Stok"
       min="1">

<!-- Kategori -->
<select name="kategori" class="form-control mb-2">
    <option value="anime"
        {{ $katalog->kategori == 'anime' ? 'selected' : '' }}>
        Anime
    </option>
    <option value="game"
        {{ $katalog->kategori == 'game' ? 'selected' : '' }}>
        Game
    </option>
</select>

<!-- Ukuran -->
<label>Ukuran:</label><br>
@foreach(['S','M','L','XL','XXL'] as $size)
    <input type="checkbox"
           name="ukuran[]"
           value="{{ $size }}"
           {{ in_array($size, $katalog->ukuran ?? []) ? 'checked' : '' }}>
    {{ $size }}
@endforeach

<br><br>

<!-- Gambar Lama -->
@if($katalog->gambar)
    <p>Gambar Saat Ini:</p>
    <img src="{{ asset('storage/'.$katalog->gambar) }}"
         width="150"
         class="mb-2">
@endif

<!-- Upload Gambar Baru -->
<input type="file" name="gambar" class="form-control mb-2">

<button class="btn btn-success">Update</button>

</form>
</div>
@endsection