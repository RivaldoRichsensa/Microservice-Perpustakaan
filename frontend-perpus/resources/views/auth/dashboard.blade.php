@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<div class="d-flex align-items-center justify-content-between">
  <h3>Dashboard</h3>
  <a class="btn btn-success" href="{{ route('books') }}">Lihat Buku</a>
</div>
@endsection
