<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

@extends('layout.index')

@section('template')
    <div class="task-container">

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action={{ url("/task/$task->id") }} method="post">
            @method('PUT')
            @csrf
            <div class="taskcont">
                <h1 class="tasktitle">Edit Tugas</h1>
                <div class="taskform-edit">
                    {{-- Nama Tugas --}}
                    <div class="mb-3">
                        <label for="nama" class="form-label-edit">Nama Kegiatan</label>
                        <input type="text" class="form-control form-edit" id="nama" name="nama" value="{{ $task->nama }}"
                            autocomplete="off" maxlength="25" required>
                    </div>

                    {{-- Status Tugas --}}
                    <div class="mb-3">
                        <label for="status" class="form-label-edit">Status</label>
                        <select name="status" class="form-select form-edit" id="status" required>
                            <option value="Belum dikerjakan"
                                {{ $task->status_task == 'Belum dikerjakan' ? 'selected' : '' }}>
                                Belum dikerjakan</option>
                            <option value="Sedang dikerjakan"
                                {{ $task->status_task == 'Sedang dikerjakan' ? 'selected' : '' }}>
                                Sedang dikerjakan</option>
                            <option value="Sudah Dikerjakan"
                                {{ $task->status_task == 'Sudah dikerjakan' ? 'selected' : '' }}>
                                Sudah dikerjakan</option>
                        </select>
                    </div>

                    {{-- Prioritas Tugas --}}
                    <div class="mb-3">
                        <label for="prioritas" class="form-label-edit">Prioritas</label>
                        <select name="prioritas" class="form-select form-edit" id="prioritas" required>
                            <option value="1" {{ $task->prioritas_task == 'Sangat Penting' ? 'selected' : '' }}>Sangat
                                Penting
                            </option>
                            <option value="2" {{ $task->prioritas_task == 'Penting' ? 'selected' : '' }}>Penting
                            </option>
                            <option value="3" {{ $task->prioritas_task == 'Tidak Penting' ? 'selected' : '' }}>Tidak
                                Penting
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label-edit">Tanggal</label>
                        <input type="date" class="form-control form-edit" id="tanggal" name="tanggal"
                            value={{ $task->tanggal }}>
                    </div>

                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label-edit">Catatan</label>
                    <textarea class="form-control form-edit" id="deskripsi" name="deskripsi" rows="3" maxlength="255" style="resize: none;">{{ $task->deskripsi }}</textarea>
                </div>
                <div class="modal-footer tmbluptmbh">
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Simpan Perubahan?')">Update</button>
                </div>
                {{-- <div class="modal-footer">
                    <a href="{{ route("detail", $task->id)}}" class="btn btn-secondary">Batal</a>
                </div> --}}
            </div>
        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    @include('footer')
@stop
