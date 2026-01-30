@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="fw-bold mb-0">Order-Service: Orders</h4>
  <a href="/dashboard" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

@if(!empty($endpoint_used))
  <div class="alert alert-info py-2">Endpoint: <code>{{ $endpoint_used }}</code></div>
@endif

@if(!empty($error))
  <div class="alert alert-warning">{{ $error }}</div>
@endif

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th style="width:160px">ID</th>
          <th>Status</th>
          <th>Total</th>
          <th style="width:140px"></th>
        </tr>
      </thead>
      <tbody>
      @forelse($orders as $o)
        <tr>
          <td class="text-monospace">{{ $o['id'] ?? $o['orderId'] ?? '-' }}</td>
          <td>{{ $o['status'] ?? '-' }}</td>
          <td>{{ $o['total'] ?? $o['amount'] ?? '-' }}</td>
          <td>
            @php $id = $o['id'] ?? $o['orderId'] ?? null; @endphp
            @if($id)
              <a class="btn btn-sm btn-primary" href="/orders/{{ $id }}">Detail</a>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
