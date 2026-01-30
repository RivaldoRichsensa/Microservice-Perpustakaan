@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">Pinjaman Saya</div>
  <div class="card-body">
    @if($error)
      <div class="alert alert-warning mb-3">{{ $error }}</div>
    @endif

    <pre class="mb-0">{{ json_encode($items, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
  </div>
</div>
@endsection
