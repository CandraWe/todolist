<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LogIn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">

</head>

<body class="body-login">

    {{-- <div class="login-container text-center"> --}}
    <div class="logcont">
        <h1 class="judul-login">Log In</h1>
        {{-- <div class="row justify-content-center"> --}}
        <div class="row">
            {{-- <div class="col-md-8 col-sm-12"> --}}
            <div class="col">
                {{-- <div class="card border-0 shadow-lg"> --}}
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/login/submit') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control form-login" id="email" name="email"
                                placeholder="example@gmail.com" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control form-login" id="password" name="password"
                                placeholder="Masukkan password" minlength="8" maxlength="20" autocomplete="off"
                                required>
                        </div>
                        <button type="submit" class="btn btn-login w-100">Login</button>
                    </form>
                </div>
                <div class="logindaftar">
                    Belum punya akun?
                    <a href="{{ url('/daftar') }}">Daftar</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
