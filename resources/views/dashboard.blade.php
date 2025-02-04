@extends("layout.index")

@section('template')
{{-- urutannya sesuai di sini --}}
    {{-- foreach perulangan 
    isi ($daftar) sesuai dengan variabel di listcontroller
    sesudah as itu namanya bebas --}}
        {{--@foreach ($daftar as $list)--}}
    {{-- untuk php bisa pakai kurung kurawal dua {{ kode nya disini}} --}}
        {{--<h1>Nama : {{ $list -> nama }}</h1>
        @endforeach--}}

    <h1><?= $data_judul ?></h1>
@endsection