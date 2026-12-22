<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\GedeController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/kelas', function () {
    return view('kelas');
});
Route::get('/page', [PageController::class, 'page']);

Route::get('/gede', [GedeController::class, 'index']);

Route::get('/gede', function () {
    $biodata = DB::table('biodata')->first();
    $prodi = DB::table('prodi')->where('slug', 'informatika')->first();

    return view('gede', compact('biodata', 'prodi'));
});