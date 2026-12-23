@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh; background-color:#fdeff4;">

    <div class="text-center">

        <!-- Logo -->
        <div class="mb-3">
            
            <img src="{{ asset('gambar/logo.png') }}" alt="Logo" width="150" class="me-2">
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif
        <!-- Card Login -->
        <div class="card shadow p-4" style="width: 400px; border-radius: 15px;">
<h3 class="fw-bold text-center" style="color:#e83e8c;">LOGIN</h3>
            <form method="POST" action="{{ route('login.process') }}">
                @csrf   

                <div class="mb-3 text-start">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    
                    <a href="{{ route('password.request') }}" class="text-pink text-decoration-none">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-pink w-100">
                    Masuk
                </button>

            </form>

            <div class="mt-3">
                <p class="mb-1">Belum punya akun?
                    <a href="{{ route('register') }}" class="text-pink  text-decoration-none">Daftar sekarang</a>
                </p>
                
            </div>

        </div>

    </div>

</div>

@endsection