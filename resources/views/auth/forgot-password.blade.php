@extends('layouts.app') 

@section('content')
<div class="justify-content-center align-items-center" style="min-height: 90vh; background-color:#fdeff4;">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <h4 class="fw-bold text-pink mt-2 text-center">
                        Lupa Password
                    </h4>

                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-pink w-100">
                            Kirim Link Reset
                        </button>

                        <div class="btn btn-pink w-100 mt-3">
                            <a href="{{ route('login') }}" class="text-white text-decoration-none">
                                Kembali ke Login
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection