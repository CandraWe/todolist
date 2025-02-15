<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

@extends('layout.index')

@section('template')
    <div class="task-container">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action={{ url("/task/$task->id") }} method="post">
            @method('PUT')
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Tugas</h1>
                </div>
                <div class="modal-body">
                    {{-- Nama Tugas --}}
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Tugas</label>
                        <input type="text" class="form-control" id="nama" name="edit_nama"
                            value="{{ $task->nama }}" required>
                    </div>

                    {{-- Status Tugas --}}
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="edit_status" class="form-select" id="status" required>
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
                        <label for="prioritas" class="form-label">Prioritas</label>
                        <select name="edit_prioritas" class="form-select" id="prioritas" required>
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
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="edit_deskripsi" rows="3" maxlength="255"
                            style="resize: none;">{{ $task->deskripsi }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal"
                            value={{ $task->tanggal }}>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    @include('footer')
@stop
