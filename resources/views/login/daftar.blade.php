<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">

</head>

<body class="body-daftar">

    <div class="dafcont">
        <h1 class="judul-daftar">Daftar Akun</h1>
        <div class="row">
            <div class="col">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $eror)
                                    <li>{{ $eror }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/daftar/submit') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control form-daftar" id="name" name="nama_user"
                                placeholder="username" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control form-daftar" id="email" name="email_user"
                                placeholder="example@gmail.com" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control form-daftar" id="password" name="password_user"
                                placeholder="Masukkan Password" minlength="8" maxlength="20" autocomplete="off"
                                required>
                        </div>
                        <button type="submit" class="btn btn-register w-100">Daftar</button>
                    </form>
                </div>
                <div class="logindaftar">
                    Sudah punya akun?
                    <a href="{{ url('/login') }}">Login</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
