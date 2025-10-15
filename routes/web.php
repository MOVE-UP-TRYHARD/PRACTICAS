<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EspecieController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/coleccion', function () {
    return view('coleccion');
})->name('coleccion');

Route::get('/hymenoptera', function () {
    return view('hymenoptera');
})->name('hymenoptera');

Route::get('/orthoptera', function () {
    return view('orthoptera');
})->name('orthoptera');

Route::get('/hemiptera', function () {
    return view('hemiptera');
})->name('hemiptera');

Route::get('/coleoptera', function () {
    return view('coleoptera');
})->name('coleoptera');

Route::get('/lepidoptera', function () {
    return view('lepidoptera');
})->name('lepidoptera');

Route::get('/diptera', function () {
    return view('diptera');
})->name('diptera');

// Ruta para el detalle de especies
Route::get('/especie/{especie}', [EspecieController::class, 'showDetail'])->name('especie.detalle');

Route::get('/especie/{slug}', [EspecieController::class, 'show'])->name('especie.show');
Route::get('/especie/{slug}/morfologia', [EspecieController::class, 'morfologia'])->name('especie.morfologia');
Route::get('/especie/{slug}/metamorfosis', [EspecieController::class, 'metamorfosis'])->name('especie.metamorfosis');

Route::get('/nueva-especie', function () {
    return view('nueva-especie'); // Vista que contiene el formulario
})->name('nueva-especie');
