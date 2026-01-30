<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perpus Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/dashboard">Perpus</a>
    <div class="ms-auto d-flex gap-2">
      <a class="btn btn-outline-light btn-sm" href="/books">Books</a>
      <a class="btn btn-outline-light btn-sm" href="/loans/me">My Loans</a>
      <form method="POST" action="/logout">
        @csrf
        <button class="btn btn-light btn-sm">Logout</button>
      </form>
    </div>
  </div>
</nav>

<main class="container py-4">
  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold">Error</div>
      <div>{{ $errors->first() }}</div>
    </div>
  @endif

  @yield('content')
</main>
</body>
</html>
