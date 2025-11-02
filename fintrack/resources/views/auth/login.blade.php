<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FinTrack</title>
    <link rel="stylesheet" href="{{ asset('css/WelcomeLogin.css') }}">
</head>
<body>

<canvas id="particle-canvas"></canvas>

<div class="content-container">
    <h1>Masuk ke FinTrack</h1>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

   <form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Password" required>

    <label style="display:block; margin-top:10px;">
        <input type="checkbox" name="remember"> Ingatkan saya
    </label>

    <button type="submit">Masuk</button>
</form>

    <p class="register-link">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>

<script src="{{ asset('js/WelcomeLogin.js') }}"></script>
</body>
</html>
