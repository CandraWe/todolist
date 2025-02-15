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
    function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|max:20'
        ]);

        $dataLogin = $request->only("email", "password"); // keys ini harus sama dengan di database dan nama yang diambil ambil name input
        if (Auth::attempt($dataLogin)) { // proses login
            return redirect("/dashboard");
        } else {
            return redirect("/login")->with("error", "email atau password salah");
        }
    }

    function logout()
    {
        // Session::flush();
        Auth::logout();
        return redirect('/login');
    }
}