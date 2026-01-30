@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h4 class="mb-0">Pinjaman Saya</h4>
    <div class="text-muted">GET /library/loans/me</div>
  </div>
  <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">← Kembali</a>
</div>

@if(!empty($error))
  <div class="alert alert-warning">Gagal ambil pinjaman: {{ $error }}</div>
@endif

<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped mb-0 align-middle">
        <thead>
          <tr>
            <th style="width:90px">ID</th>
            <th>Buku</th>
            <th>Status</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
          </tr>
        </thead>
        <tbody>
          @forelse($loans as $l)
            <tr>
              <td>{{ data_get($l,'id','-') }}</td>
              <td>{{ data_get($l,'book.title', data_get($l,'bookTitle','-')) }}</td>
              <td>{{ data_get($l,'status','-') }}</td>
              <td>{{ data_get($l,'createdAt', data_get($l,'created_at','-')) }}</td>
              <td>{{ data_get($l,'returnedAt', data_get($l,'returned_at','-')) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Belum ada pinjaman.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
