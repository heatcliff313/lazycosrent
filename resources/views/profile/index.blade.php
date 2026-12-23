@extends('layouts.app')

@section('content')

<br><br>

<section class="text-white py-5"
style="background: linear-gradient(135deg,#e83e8c,#ff416c);">
    <div class="container">
        <h1 class="fw-bold">Profil Pengguna</h1>
        <p class="mb-0">Kelola informasi akun Anda</p>
    </div>
</section>


<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow border-0 rounded-4 p-4">

<div class="text-center mb-4">

<i class="bi bi-person-circle"
style="font-size:80px;color:#e83e8c;"></i>

<h4 class="mt-3 fw-bold">{{ $user->name }}</h4>

<p class="text-muted">{{ $user->email }}</p>

</div>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif


<form method="POST" action="{{ route('profile.update') }}">
@csrf

<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text"
name="name"
class="form-control"
value="{{ $user->name }}">
</div>


<div class="mb-3">
<label class="form-label">Email</label>
<input type="email"
name="email"
class="form-control"
value="{{ $user->email }}" readonly>
</div>

<div class="mb-3">
<label class="form-label">Phone</label>
<input type="text"
name="phone"
class="form-control"
value="{{ $user->phone }}">
</div>

<div class="text-end">
<button class="btn text-white"
style="background:#e83e8c">
Update Profil
</button>
</div>

</form>

</div>
</div>
</div>
</div>

@endsection