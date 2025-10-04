<!-- resources/views/auth/login.blade.php -->
<!doctype html>
<html>
<head><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container" style="max-width:480px">
  <h3 class="mb-3">Login</h3>

  @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div class="mb-2">
      <input type="email" name="email" class="form-control" placeholder="email" value="{{ old('email') }}" required>
    </div>
    <div class="mb-2">
      <input type="password" name="password" class="form-control" placeholder="password" required>
    </div>
    <button class="btn btn-primary w-100">Login</button>
  </form>
</div>
</body>
</html>
