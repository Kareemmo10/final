<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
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

        .btn-gradient {
            background: linear-gradient(90deg, #2563eb, #1e40af);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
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
<body class="bg-light text-white">

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #1f2937; box-shadow: 0 2px 10px rgba(0,0,0,0.3);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/" style="color: #3b82f6;">Nti</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="/">Home</a>
        </li>
        @guest
            <li class="nav-item">
              <a class="nav-link" href="/register">Sign Up</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/login">Login</a>
            </li>
        @endguest
        @auth
            <li class="nav-item">
              <a class="nav-link" href="/profile">Profile</a>
            </li>
            <li class="nav-item">
                <form action="/logout" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link" style="color: #d1d5db !important; font-weight: inherit;">Logout</button>
                </form>
            </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="text-center">
    @auth
        <h1 class="display-4 fw-bold mb-3" style="color: #fff;">Welcome back, <span style="color: #60a5fa;">{{ Auth::user()->name }}</span>!</h1>
        <a href="/profile" class="btn btn-gradient mt-4">Go to Profile</a>
    @endauth
    @guest
        <h1 class="display-4 fw-bold mb-3" style="color: #fff;">Welcome!</h1>
        <p class="lead" style="color: #9ca3af;">Please log in or register to continue.</p>
        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="/login" class="btn btn-gradient">Login</a>
            <a href="/register" class="btn btn-outline-light">Sign Up</a>
        </div>
    @endguest
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>