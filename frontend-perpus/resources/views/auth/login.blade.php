@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="fw-bold mb-3 text-center">Login</h3>

        <form method="POST" action="/login" class="d-grid gap-3">
          @csrf
          <div>
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required value="{{ old('email') }}">
          </div>

          <div>
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
          </div>

          <button class="btn btn-primary">Login</button>
        </form>

        <div class="text-center mt-3">
          Belum punya akun? <a href="/register">Daftar</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
