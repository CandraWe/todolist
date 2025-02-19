<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CanDream</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body class="body-nav">

    <?php
    use App\Models\Lists;
    $daftar = Lists::all();
    ?>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a href="/dashboard">
                <img class="brandlogo" src="{{ asset('img/LogoTodolist.png') }}" alt="CanDream Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a id="navbarContent" class="collapse navbar-collapse navbar-brand" href="/dashboard">Home</a>

            <a id="navbarContent" class="collapse navbar-collapse navbar-brand" href="/list">Kegiatan</a>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto">
                    @if (Auth::check())
                        <h4 class="nav-profile">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-person-fill" viewBox="0 0 16 16">
                                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                            </svg>
                            {{ Auth::user()->name }}
                        </h4>
                    @endif
                    <li class="nav-item">
                        <form action={{ url('/logout') }} method="POST">
                            @csrf
                            <button type="submit" class="btn" onclick="return confirm('Anda yakin?')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-escape">
                                    <path
                                        d="M8.538 1.02a.5.5 0 1 0-.076.998 6 6 0 1 1-6.445 6.444.5.5 0 0 0-.997.076A7 7 0 1 0 8.538 1.02z" />
                                    <path
                                        d="M7.096 7.828a.5.5 0 0 0 .707-.707L2.707 2.025h2.768a.5.5 0 1 0 0-1H1.5a.5.5 0 0 0-.5.5V5.5a.5.5 0 0 0 1 0V2.732z" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            </>
    </nav>

    @yield('template')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let nav = document.querySelector('.navbar');
            nav.classList.add('navbar-expand-lg');
        });
    </script>
</body>

</html>
