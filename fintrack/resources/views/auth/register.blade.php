<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - FinTrack</title>
    <link rel="stylesheet" href="{{ asset('css/WelcomeLogin.css') }}">
</head>
<body>

<canvas id="particle-canvas"></canvas>

<div class="content-container">
    <h1>Buat Akun FinTrack</h1>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <!-- Tambahkan field username -->
        <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
        <button type="submit">Daftar</button>
    </form>

    <p class="register-link">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
</div>

<script src="{{ asset('js/WelcomeLogin.js') }}"></script>
</body>
</html>
