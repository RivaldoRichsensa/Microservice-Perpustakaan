@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h4 class="mb-0">Dashboard Perpustakaan</h4>
    <div class="text-muted">List Buku + Stok Tersedia</div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('dashboard.loans.me') }}" class="btn btn-outline-primary">Pinjaman Saya</a>
    <form method="POST" action="/logout">
      @csrf
      <button class="btn btn-outline-danger">Logout</button>
    </form>
  </div>
</div>

@if (session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
@endif

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
  </div>
@endif

@if(!empty($booksError))
  <div class="alert alert-warning">Gagal ambil buku: {{ $booksError }}</div>
@endif

<div class="card">
  <div class="card-header">Daftar Buku</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped mb-0 align-middle">
        <thead>
          <tr>
            <th style="width:90px">ID</th>
            <th>Judul</th>
            <th>Author</th>
            <th>Category</th>
            <th style="width:150px">Stok</th>
            <th style="width:170px"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($books as $b)
            @php
              $stock =
                data_get($b,'stock')
                ?? data_get($b,'availableStock')
                ?? data_get($b,'available')
                ?? data_get($b,'available_count')
                ?? data_get($b,'copiesAvailable')
                ?? '-';
            @endphp
            <tr>
              <td>{{ data_get($b,'id','-') }}</td>
              <td>
                <div class="fw-semibold">{{ data_get($b,'title','-') }}</div>
                <div class="text-muted small">ISBN: {{ data_get($b,'isbn','-') }}</div>
              </td>
              <td>{{ data_get($b,'author','-') }}</td>
              <td>{{ data_get($b,'category','-') }}</td>
              <td>
                <span class="badge text-bg-secondary">{{ $stock }}</span>
              </td>
              <td>
                <form method="POST" action="{{ route('dashboard.loans') }}" class="d-flex gap-2">
                  @csrf
                  <input type="hidden" name="book_id" value="{{ data_get($b,'id') }}">
                  <button class="btn btn-primary btn-sm">Pinjam</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada buku.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
