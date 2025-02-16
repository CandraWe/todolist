{{-- Ini dalah tampilan utama user ketika membukka website --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CanDream</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body class="welcome">
    <div class="welcome-container">
        <img src="{{ asset('img/LogoTodolist.png') }}" alt="CanDream Logo" class="logo-brand mb-4">
        <h1 class="welcome-title">Selamat Datang di CanDream</h1>
        <p class="welcome-description">Platform website untuk menyimpan dan mengelola rencana harian Anda.</p>
        <p class="welcome-description">Pilih salah satu untuk melanjutkan:</p>
        <a href="{{ url('/login') }}" class="btn btn-option btn-login">Login</a>
        <a href="{{ url('/daftar') }}" class="btn btn-option btn-register">Daftar</a>
    </div>
</body>

</html>
