<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function daftar()
    {
        return view('login.daftar');
    }
    function tambah(Request $request)
    {
        $request->validate(
            [
                'nama_user' => 'required',
                'email_user' => 'required|email|unique:users,email',
                'password_user' => 'required|string|min:8|max:20'
            ]);
            // mengkustomisasi pesan error required
            // [
            //     'nama_user.required' => 'Nama tidak boleh kosong, silakan isi terlebih dahulu.',
            //     'email_user.required' => 'Email wajib diisi, masukkan email yang valid.',
            //     'email_user.email' => 'Format email tidak valid, contoh: user@example.com.',
            //     'password_user.required' => 'Password tidak boleh kosong. Minimal 8 karakter dan maksimal 20 karakter.'
            // ]
        // );

        // Masukkan data ke database
        $user = new User();
        $user->name = $request->nama_user;
        $user->email = $request->email_user;
        $user->password = bcrypt($request->password_user);
        $user->save();
        return redirect('/login')->with('success', 'Pendaftaran berhasil, silakan login.');
    }

}
