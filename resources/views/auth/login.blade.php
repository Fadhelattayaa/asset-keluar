<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
    <div class="login-box">
        <img src="{{ asset('logo.png') }}" width="80" class="mb-3 d-block mx-auto">
        <h3 class="text-center login-title mb-4">LOGIN</h3>
        <h3 class="text-center login-title mb-4">SISTEM INFORMASI MANAJEMEN ASET</h3>

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="fw-semibold">Username</label>
                <input type="username" name="username" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-login w-100">Masuk</button>

            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    {{ $errors->first() }}
                </div>
            @endif
        </form>
    </div>
</body>
</html>
