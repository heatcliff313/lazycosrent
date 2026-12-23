@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh; background-color:#fdeff4;">

      
    <div class="card p-4 shadow" style="width: 400px; border-radius: 15px;">
        
        <h3 class="fw-bold text-center" style="color:#e83e8c;">REGISTRASI</h3>

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            {{-- Nama --}}
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                <small class="text-muted">
Email tidak dapat diubah.
</small>
            </div>

            {{-- Nomor Telepon --}}
            <div class="mb-3">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn w-100 text-white" style="background-color:#e83e8c;">
                Daftar
            </button>

        </form>

        <div class="text-center mt-3">
            Sudah punya akun? 
            <a href="{{ route('login') }}" style="color:#e83e8c; text-decoration: none;">Masuk</a>
        </div>

    </div>
</div>
@endsection