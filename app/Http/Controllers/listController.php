<?php

namespace App\Http\Controllers;

// dipanggil
use App\Models\lists;
use Illuminate\Http\Request;

class listController extends Controller
{
    //Atribut
    // Methode / function

    // dari web atau router kemudian ke controller
    // nanti dari controller akan di kirim ke views
    
    // tampil list
    public function index(){
        // untuk menampilkan tabel database
        // $list = lists::all();


        // echo "hallo index";
        
        // di view tambah , kemudian array untuk tujuan selanjutnya
        // data_judul ini adalah nama variabel dan $judul adalah isi variabel
        //  => maksudnya isi variabel nya

        $judul = "Ini List Saya";

        // jangan ada dobel return
        // parsing data atau cara ngirim data dari views ke router dengan memanggil dashboard
        // cara memanggil function apabila di dashboard harus di parsing atau di []
        // return view("dashboard", ["daftar"=> $list, "data_judul" => $judul]);

        // kalau bukan di dashboard tidak usah di parsing atau di []
        return view("dashboard", ["data_judul" => $judul]);

    }

    // tambah list
    // ditampilkan di layout
    public function tambah(Request $request){
        // echo "hallo tambah";
        
        // cara tambah list baru part1
        $tambah = new lists;
        // -> (isinya sesuai dengan nama kolom di database) => "isi nya apa"
            $tambah->nama = $request->nama_list;
        $tambah-> save();

        // cara tambah list baru part2
        // lists::create([
        //     // " (isinya sesuai dengan nama kolom di database)" => "isi nya apa"
        //     "nama" => "Tugas MP"
        // ]);
    }

    // proses masukkan ke database
    public function store(){
        
        
    }

    // part 1
    // agar bisa menghapus melalui link
    // di parameter nya tambahkan $id
    // kemudian di web nya 
    public function hapus($id){
    $hapus = lists::find($id);

    $hapus->delete();

    }
    // part 2
    // public function hapus(){
    //     $hapus = lists::find(5);

    // $hapus->delete();

    // }

    // public funtion update(){
        
    // }


}
