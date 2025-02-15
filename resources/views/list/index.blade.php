<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

@extends('layout.index')

@section('template')
    @php
        use App\Models\Lists;
        $daftar = Lists::all();
    @endphp

    <div class="list-dashboard p-3 w-100 d-flex justify-content-center">
        @if ($errors->any())
            <div class="alert alert-danger w-100">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="list-container ">
            <h1 class="submenu-title text-center ">List Saya </h1>
            <div class="list-item-container p-4 shadow-lg rounded">
                <h3>Tambah List Baru</h3>
                <form method="POST" action="{{ url('/tambahlist') }}">
                    @csrf
                    <input type="text" class="form-control" id="nama-list" name="nama_list"
                        placeholder="Masukkan Nama List" required>
                    <div class="pt-3 modal-footer">
                        <button type="submit"
                            class="btn btn-success d-flex justify-content-between align-items-center gap-2">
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

            <div class="list-item-container shadow-lg rounded w-100 mt-5 mb-4">
                <ul>
                    <h3 class="pt-3"> Daftar List saya </h3>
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
                                <button class="btn btn-danger d-flex align-items-center gap-2"
                                    onclick="return confirm('Anda yakin?')">
                                    Hapus
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5z" />
                                        <path
                                            d="M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1z" />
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
