<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vaccination System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('health-workers.index') }}">BMC Vaccination</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="{{ route('health-workers.index') }}">Health Workers</a></li>
      <!-- Optional: add more modules -->
      <li class="nav-item"><a class="nav-link" href="{{ route('reminders.index') }}">Reminders</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('vaccinations.index') }}">Vaccinations</a></li>
    </ul>
  </div>
</nav>

<main class="container my-4">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
