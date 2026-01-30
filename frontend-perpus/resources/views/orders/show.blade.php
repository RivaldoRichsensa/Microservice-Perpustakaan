@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="fw-bold mb-0">Order Detail</h4>
  <a href="/orders" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

@if(!empty($endpoint_used))
  <div class="alert alert-info py-2">Endpoint: <code>{{ $endpoint_used }}</code></div>
@endif

<div class="card shadow-sm">
  <div class="card-body">
    <pre class="bg-light border rounded p-3 mb-0">{{ json_encode($order, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
  </div>
</div>
@endsection
