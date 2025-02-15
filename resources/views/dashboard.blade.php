<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

    @extends('layout.index')

    @section('template')
        @php
            use App\Models\User;

            $nama = User::all();
        @endphp

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="container text-center mt-5 mb-5"
            style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 40px; border-radius: 20px; box-shadow: 0 8px 16px rgba(0,0,0,0.5);">
            @foreach ($nama as $username)
                <h1 class="mb-4" style="font-size: 36px; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.7);">
                    Selamat
                    Datang,
                    {{ $username->name }}!</h1>
            @endforeach
            <p class="mt-3" style="font-size: 18px;">Ini adalah halaman utama setelah Anda berhasil login. </p>
            <p class="mt-3" style="font-size: 18px;"> Nikmati fitur-fitur yang menarik dan mulailah memanajemen To-Do List
                dengan mudah.</p>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" onclick="window.location.href='/list' ">Lanjut</button>
            </div>
        </div>
            @include('footer')
@endsection
