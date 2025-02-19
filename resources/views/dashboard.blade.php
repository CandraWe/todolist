<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body>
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
        <div class="dashboard">
            <div class="container dash-cont">
                <h1> Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p>Anda berhasil login</p>
                <p>Terima kasih karena sudah menggunakan platform CanDream</p>
                <p> Nikmati fitur-fitur yang menarik dan mulailah memanajemen rencana harian Anda
                    dengan mudah menggunakan fitur-fitur yang tersedia di CanDream.</p>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-next" onclick="window.location.href='/list' ">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-arrow-right-square" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15 2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1zM0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4.5 5.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z" />
                        </svg>
                        Lanjut
                    </button>
                </div>
            </div>
            @include('footer')
        </div>
    @endsection
</body>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
        });
    </script>
@endif
