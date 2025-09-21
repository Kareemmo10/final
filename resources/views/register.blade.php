<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #141e30, #243b55);
            font-family: 'Inter', sans-serif;
        }

        .navbar-nav .nav-link {
            color: #d1d5db !important;
            transition: color 0.3s, transform 0.2s;
        }
        .navbar-nav .nav-link:hover {
            color: #60a5fa !important;
            transform: translateY(-2px);
        }
        .navbar-nav .nav-link.active {
            color: #3b82f6 !important;
            font-weight: 600;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem;
            background: #374151;
            border: 1px solid #4b5563;
            color: #fff;
        }
        .form-control::placeholder {
            color: #9ca3af;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59,130,246,0.3);
            background: #4b5563;
            color: #fff;
        }

        .btn-gradient {
            background: linear-gradient(90deg, #2563eb, #1e40af);
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 600;
            color: #fff;
            transition: transform 0.2s, opacity 0.2s;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #1f2937; box-shadow: 0 2px 10px rgba(0,0,0,0.3);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" style="color: #3b82f6;">Nti</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="/register">Sign Up</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/login">Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card shadow-lg p-4 rounded-4" style="max-width: 400px; width: 100%; background: #1f2937; color: #fff; border: none;">
    <h2 class="text-center mb-4">Register</h2>

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
        </div>
        <button type="submit" class="btn w-100 btn-gradient">Sign Up</button>
    </form>

    <p class="text-center mt-3 mb-0">
      Already have an account?
      <a href="/login" class="text-decoration-none" style="color: #60a5fa;">Login</a>
    </p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>