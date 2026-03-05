@extends('layouts.app') {{-- sesuaikan --}}

@section('content')
<div class="justify-content-center align-items-center" style="min-height: 90vh; background-color:#fdeff4;">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <h4 class="fw-bold text-pink mt-2 text-center">
                        Reset Password
                    </h4>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ request()->email }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Password Baru</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Konfirmasi Password</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-pink w-100">
                            Reset Password
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection