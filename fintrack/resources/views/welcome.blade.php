<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di FinTrack</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/WelcomeLogin.css') }}">
</head>
<body>

<canvas id="particle-canvas"></canvas>

<div class="content-container">
    <h1>Selamat Datang di FinTrack</h1>
    <p>Kelola keuangan Anda dengan mudah, catat pemasukan & pengeluaran, dan pantau kesehatan finansial Anda setiap saat.</p>
    <a href="{{ url('/login') }}" class="login-btn">Masuk untuk Memulai</a>
</div>

<!-- Custom JS -->
<script src="{{ asset('js/WelcomeLogin.js') }}"></script>
</body>
</html>
