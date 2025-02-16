<?php
namespace App\Http\Controllers;

use App\Models\Task; // Pastikan model Task sudah dibuat
use App\Models\Lists;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $todo = Task::all();
        return view('task.index', compact('tasks'));
    }

    public function store(Request $request)
    {

        // kita vaildate data dulu yang diinputnya agar tidak diisi kosong oleh user
        $request->validate([
            'nama_task' => 'required|string|max:25',
            'deskripsi' => 'required|string|max:255',
        ]);

        $tambah = new Task;
        $tambah->nama = $request->nama_task;
        $tambah->status = 'Belum dikerjakan';
        $tambah->prioritas = $request->prioritas_task;
        $tambah->deskripsi = $request->deskripsi;
        $tambah->tanggal = $request->deadline;
        $tambah->id_list = $request->id_list;
        $tambah->save();

        return redirect()->back();
        // return redirect (('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $task = Task::find($id);

        return view("task.edit", ["task" => $task]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:25',
            'status' => 'required',
            'prioritas' => 'required',
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date'
        ]);

        $todo = Task::findOrFail($id);
        $todo->update([
            'nama' => $request->nama,
            'status' => $request->status,
            'prioritas' => $request->prioritas,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal
        ]);
        $todo->save();

        return redirect("detail/$todo->id_list");
        // return redirect('/task')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back();
        // return redirect('/task')->with('success', 'Tugas berhasil dihapus!');
    }

}
