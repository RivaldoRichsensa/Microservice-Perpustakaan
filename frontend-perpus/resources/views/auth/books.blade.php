@extends('layouts.app', ['title' => 'Daftar Buku'])

@section('content')
<h3 class="mb-3">Daftar Buku</h3>

<table class="table table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Judul</th>
      <th>Penulis</th>
      <th>Stok</th>
    </tr>
  </thead>
  <tbody>
  @foreach(($books ?? []) as $i => $b)
    <tr>
      <td>{{ $i+1 }}</td>
      <td>{{ $b['title'] ?? '-' }}</td>
      <td>{{ $b['author'] ?? '-' }}</td>
      <td>{{ $b['stock'] ?? '-' }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection
