<!doctype html>
<html>
<head><meta charset="utf-8"><title>Me</title></head>
<body>
  <h2>Profil</h2>

  <pre>{{ json_encode($user, JSON_PRETTY_PRINT) }}</pre>

  <form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
  </form>
</body>
</html>
