@extends('layouts.app', ['title' => 'Register'])

@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="fw-bold mb-3 text-center">Register</h3>

        <form method="POST" action="/register" class="d-grid gap-3">
          @csrf
          <div>
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required value="{{ old('email') }}">
          </div>

          <div>
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
            <div class="form-text">Minimal 6 karakter.</div>
          </div>

          <div>
            <label class="form-label">Nama</label>
            <input class="form-control" type="text" name="name" value="{{ old('name') }}">
          </div>

          <div>
            <label class="form-label">NIM</label>
            <input class="form-control" type="text" name="nim" value="{{ old('nim') }}">
          </div>

          <div>
            <label class="form-label">Prodi</label>
            <input class="form-control" type="text" name="prodi" value="{{ old('prodi') }}">
          </div>

          <button class="btn btn-success">Register</button>
        </form>

        <div class="text-center mt-3">
          Sudah punya akun? <a href="/login">Login</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
