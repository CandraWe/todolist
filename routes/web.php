<?php

// harus diimpor dulu
// use App
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ListController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Daftar 
Route::get('/daftar', [AuthController::class, 'daftar'])->name('daftar');
Route::post('/daftar/submit', [AuthController::class, 'tambah'])->name('prosesdaftar');

// Login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login/submit', [LoginController::class, 'login'])->name('proseslogin');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// dari router ke controller baru ke view
// index ini nama funcion di controller
// Route::get('/layout', [ListController::class, "index"]);
// middleware auth untuk mengecek apakah user sudah login atau belum
Route::get('/dashboard', [ListController::class, 'dashboard'])->middleware('auth')->name('dashboard');

Route::get('/list', [ListController::class, 'index'])->name('task')->middleware('auth');

Route::post('/tambahlist', [ListController::class, 'store'])->name('tambahlist')->middleware('auth');

Route::get('/detail/{id}', [ListController::class, 'show'])->name('detail')->middleware('auth');

// cara manggil perintah hapus part 1 ditambahkan kurung kurawal yang berisi{$id} 
Route::delete('/hapuslist/{id}', [ListController::class, 'hapus'])->name('hapuslist')->middleware('auth');

// perintah untuk memfilter
Route::get('/tasks/filter', [ListController::class, 'filtertask'])->name('tasks.filter');
// ('/hapus/{id}', [ListController::class, 'destroy']);
// cara manggil perintah hapus part 2
// Route::get('/hapus', [ListController::class, "hapus"]);


Route::get('/task', [TaskController::class, 'index'])->name('task')->middleware('auth');

Route::post('/tambahtask', [TaskController::class, 'store'])->name('tambahtask')->middleware('auth');

Route::get('/task/{id}/edit', [TaskController::class, 'edit'])->name('task.edit')->middleware('auth');

Route::put('/task/{id}', [TaskController::class, 'update'])->name('task.update')->middleware('auth');

Route::delete('/task/{id}/hapus', [TaskController::class, 'destroy'])->name('task.hapus')->middleware('auth');

