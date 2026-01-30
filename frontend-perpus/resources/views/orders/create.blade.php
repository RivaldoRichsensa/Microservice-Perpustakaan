@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-header fw-bold">Form Peminjaman Buku (Order)</div>
      <div class="card-body">
        <div class="mb-3">
          <div class="badge bg-secondary">Anggota</div>
          <div class="mt-2">
            userId: <b>{{ $userId ?? '-' }}</b> |
            email: <b>{{ $email ?? '-' }}</b>
          </div>
          <div class="text-muted small">Order akan dikirim ke Gateway: <code>{{ config('services.gateway.base_url') }}/orders</code></div>
        </div>

        <form method="POST" action="{{ route('orders.store') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Product ID (anggap ini ID buku)</label>
              <input name="productId" value="{{ old('productId', 1) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Quantity (jumlah buku)</label>
              <input name="quantity" value="{{ old('quantity', 1) }}" class="form-control" required>
            </div>
          </div>

          <button class="btn btn-success mt-3 w-100">Buat Peminjaman</button>
        </form>

        <div class="mt-3 small text-muted">
          Catatan: kalau API order kamu butuh field lain, bilang aja endpoint & payload-nya, aku sesuaikan.
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
