<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body>

    @extends('layout.index')

    @section('template')
        <div class="taskcont">
            <h1 class="tasktitle">
                {{-- sesudah di parsing di tampilkan di sini
        $ambilid itu nama variabel di listcontroller yang sudah mengambil $idlist yang berisi id nya
        nama itu nama kolom di database yang ingin di tampilkan
        --}}
                {{ $ambilid->nama }}
            </h1>
            {{-- Form Tambah Tugas --}}
            <form action="{{ route('tambahtask') }}" method="POST">
                @csrf
                <div class="taskform">
                    {{-- Input Nama Tugas --}}
                    <input type="text" name="nama_task" placeholder="Nama Kegiatan" class="form-task task-input"
                        autocomplete="off" maxlength="25" required>

                    {{-- Dropdown Prioritas --}}
                    <select name="prioritas_task" class="form-task task-input" id="prioritas" required>
                        <option value="" disabled selected>Pilih Prioritas</option>
                        <option value="Sangat Penting">Sangat Penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak Penting">Tidak Penting</option>
                    </select>

                    {{-- Input Deadline --}}
                    <span>
                        <input type="date" name="deadline" class="form-task task-input" autocomplete="off" required>
                    </span>

                    {{-- Hidden ID List --}}
                    <input type="hidden" name="id_list" value="{{ $ambilid->id }}">

                </div>
                <div class="deskripsi">
                    {{-- Input Deskripsi --}}
                    <textarea name="deskripsi" class="form-task task-input w-100" maxlength="255" style="resize: none;"
                        placeholder="Catatan" required></textarea>

                    <div class="pt-3 modal-footer tmbluptmbh">
                        <button type="submit " class="btn btn-tambah-task">
                            Tambah
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-plus-square-fill" viewBox="0 0 16 16">
                                <path
                                    d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm6.5 4.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3a.5.5 0 0 1 1 0" />
                            </svg>
                        </button>
                    </div>

                </div>
            </form>

            <hr>
            {{-- Menampilkan tugas --}}
            <h1 class="tasktitle">Daftar Tugas Anda</h1>

            <div class="tampiltugas">

                @foreach ($todo as $task)
                    <div class="card" style="width: 18rem;">

                        {{-- Agar si card memiliki warna sesuai prioritas --}}
                        <div
                            class="card-body 
    @if ($task->prioritas === 'Sangat Penting') sangatpenting 
    @elseif($task->prioritas === 'Penting') penting 
    @elseif($task->prioritas === 'Tidak Penting') tidakpenting @endif">

                            <div class="aksi">
                                <h4 class="card-title" href="#">{{ $task->nama }}</h4>
                                <div class="modal-footer">
                                    <a href="{{ url("/task/$task->id/edit") }}" class="btn edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                            <path
                                                d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                            <path fill-rule="evenodd"
                                                d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ url("/task/$task->id/hapus") }}" method="POST"
                                        class="task-inline-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn delete"
                                            onclick="return confirm('Yakin ingin menghapus?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                                <path
                                                    d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <h6 class="card-subtitle mb-2 text-body-secondary">
                                @if ($task->status === 'Sudah dikerjakan')
                                    <span class="text-success">{{ $task->status }}</span>
                                @elseif ($task->status === 'Belum dikerjakan')
                                    <span class="text-danger">{{ $task->status }}</span>
                                @elseif ($task->status === 'Sedang dikerjakan')
                                    <span class="text-primary">{{ $task->status }}</span>
                                @endif
                            </h6>

                            <p class="card-subtitle mb-2 text-body-secondary">
                                @if ($task->prioritas === 'Sangat Penting')
                                    <span class="sangatpenting" style="font-weight: bold">{{ $task->prioritas }}</span>
                                @elseif ($task->prioritas === 'Penting')
                                    <span class="penting">{{ $task->prioritas }}</span>
                                @elseif ($task->prioritas === 'Tidak Penting')
                                    <span class="tidakpenting">{{ $task->prioritas }}</span>
                                @endif
                            </p>
                            <hr>
                            <p class="card-text">{{ $task->deskripsi }}</p>
                            <div class="deadline">
                                <div class="modal-footer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                                        <path
                                            d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0" />
                                        <path
                                            d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                </div>
                                @php
                                    $deadline = \Carbon\Carbon::parse($task->tanggal);
                                @endphp
                                @if ($deadline->isPast())
                                    <span class="deadline-past">{{ $deadline->format('d F Y') }} (Waktu Habis)</span>
                                @else
                                    <span class="deadline-upcoming">{{ $deadline->format('d F Y') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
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
