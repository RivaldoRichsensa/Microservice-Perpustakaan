@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="card">
    <div class="card-header">Profil</div>
    <div class="card-body">
      <pre class="mb-0">{{ json_encode($me, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
    </div>
  </div>
</div>
@endsection
