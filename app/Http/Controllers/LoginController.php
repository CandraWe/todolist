<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    function index()
    {
        return view('login.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Cek apakah email ada di database
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->withInput();
        }

        // Jika email ditemukan, coba login
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors(['password' => 'Password yang dimasukkan salah.'])->withInput();
        }

        return redirect()->intended('/dashboard')->with('success', 'Login berhasil!');
    }

    function logout()
    {
        // Session::flush();
        Auth::logout();
        return redirect('/login')->with('success', 'Anda berhasil LogOut!');
    }
}