<?php

namespace App\Http\Controllers;

// dipanggil
use App\Models\Lists;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    //Atribut
    // Methode / function

    // dari web atau router kemudian ke controller
    // nanti dari controller akan di kirim ke views

    // tampil List
    public function index()
    {
        // untuk menampilkan tabel database
        // $List = Lists::all();


        // echo "hallo index";

        // di view tambah , kemudian array untuk tujuan selanjutnya
        // data_judul ini adalah nama variabel dan $judul adalah isi variabel
        //  => maksudnya isi variabel nya

        // $judul = "Ini List Saya";

        // jangan ada dobel return
        // parsing data atau cara ngirim data dari views ke router dengan memanggil dashboard
        // cara memanggil function apabila di dashboard harus di parsing atau di []
        // return view("dashboard", ["daftar"=> $List, "data_judul" => $judul]);

        // kalau bukan di dashboard tidak usah di parsing atau di []
        $lists = Lists::where('id_user', auth()->id())->get(); // Filter hanya milik user login
        return view('list.index', compact('lists'));
    }

    // tambah List
    // ditampilkan di layout
    public function store(Request $request)
    {
        $request->validate([
            'nama_list' => 'required|string|max:25',
        ]);

        Lists::create([
            'nama' => $request->nama_list,
            'id_user' => Auth::id(), // Ambil langsung dari user yang login
        ]);

        // echo "hallo tambah";
        // cara tambah List baru part1
        $tambah = new Lists;
        // -> (isinya sesuai dengan nama kolom di database) => "isi nya apa"
        $tambah->nama = $request->nama_list;
        $tambah->save();
        return redirect()->back(); // agar mengembalikan ke halaman sebelumnya

        // cara tambah List baru part2
        // Lists::create([
        //     // " (isinya sesuai dengan nama kolom di database)" => "isi nya apa"
        //     "nama" => "Tugas MP"
        // ]);
    }

    public function show($id)
    {
        // return $id; // mengecek apakah id nya sudah terambil
        // Lists::where("id", $id)->get(); // memanggil data dari database dengan spesifik
        $idList = Lists::find($id);
        $task = Task::where("id_List", $id)->get();
        return view("task.index", ["ambilid" => $idList, "todo" => $task]);
    }

    // part 1
    // agar bisa menghapus melalui link
    // di parameter nya tambahkan $id
    // kemudian di web nya 
    public function hapus($id)
    {
        $hapus = Lists::find($id);
        $hapus->delete();
        return redirect()->back();

    }
    // part 2
    // public function hapus(){
    //     $hapus = Lists::find(5);


    // logika filter
    public function filtertask(Request $request)
    {
        $filter = $request->input('filter');

        $query = Task::query();

        if ($filter) {
            if (in_array($filter, ['Sangat Penting', 'Penting', 'Tidak Penting'])) {
                $query->where('prioritas', $filter);
            } elseif (in_array($filter, ['Belum dikerjakan', 'Sedang Dikerjakan', 'Sudah Dikerjakan'])) {
                $query->where('status', $filter);
            }
        }

        $todo = $query->get();

        return view('task.index', compact('todo'));
    }
}
