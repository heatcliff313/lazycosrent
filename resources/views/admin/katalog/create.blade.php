@extends('admin.layouts.app')

@section('content')
<br><br><br>
<div class="container">
<h2>Tambah Katalog</h2>
<br>
<form action="{{ route('admin.katalog.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Kostum">

<textarea name="deskripsi" class="form-control mb-2" rows="5"
placeholder="- Kostum Krull
- Ukuran lingkar pinggang
- Ukuran lingkar perut
- Lengkap dengan aksesoris" 
style="height:250px;"
></textarea>

<input type="number" name="harga" class="form-control mb-2" placeholder="Harga" min="0" value="{{ old('harga') }}">

<input type="number" name="stok" class="form-control mb-2" placeholder="Stok" min="1" value="{{ old('stok', 1) }}">

<select name="kategori" class="form-control mb-2">
    <option value="anime">Anime</option>
    <option value="game">Game</option>
</select>

<label>Ukuran:</label><br>
@foreach(['S','M','L','XL','XXL'] as $size)
    <input type="checkbox" name="ukuran[]" value="{{ $size }}"> {{ $size }}
@endforeach

<br><br>

<input type="file" name="gambar" class="form-control mb-2">

<button class="btn btn-success">Simpan</button>

</form>
</div>
@endsection