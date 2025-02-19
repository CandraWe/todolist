<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body>
    @extends('layout.index')

    @section('template')
        @php
            use App\Models\Lists;

            $daftar = Lists::where('id_user', Auth::user()->id)->get();
        @endphp

        <div class="listdash">
            @if ($errors->any())
                <div class="alert w-100">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="listcont">
                <h1 class="list">Rencana Kegiatan Saya</h1>

                <div class="row listinput">
                    <h3 class="listtitle">Tambah Rencana Kegiatan Baru</h3>
                    <form method="POST" action="{{ url('/tambahlist') }}">
                        @csrf
                        <input type="text" class="form-control form-list" id="nama-list" name="nama_list"
                            placeholder="Masukkan Nama List" autocomplete="off" required>
                        <div class=" modal-footer">
                            <button type="submit " class="btn btn-tambah">
                                Tambah
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-plus-square-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm6.5 4.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3a.5.5 0 0 1 1 0" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="row listdata">
                    <ul>
                        <h4 class="pt-3 text-center"> Daftar Rencana Kegiatan saya </h4>
                    </ul>
                    <ul class="list-group">
                        @foreach ($daftar as $list)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <h5>
                                    <a href={{ url("/detail/$list->id") }} class="list-link">{{ $list->nama }}</a>
                                </h5>
                                <form action={{ url("/hapuslist/$list->id") }} method="POST">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-hapus" onclick="return confirm('Anda yakin?')">
                                        Hapus
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                            <path
                                                d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                        </svg>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @include('footer')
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
