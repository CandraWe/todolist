<?php

// harus diimpor dulu
// use App
use App\Http\Controllers\listController;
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



// dari router ke controller baru ke view
// index ini nama funcion di controller
// Route::get('/layout', [listController::class, "index"]);
Route::get('/', [listController::class, "index"]);

Route::post('/tambahlist', [listController::class, "tambah"]);
// cara manggil perintah hapus part 1 ditambahkan kurung kurawal yang berisi{$id} 
Route::get('/hapus/{id}', [listController::class, "hapus"]);
// cara manggil perintah hapus part 2
// Route::get('/hapus', [listController::class, "hapus"]);