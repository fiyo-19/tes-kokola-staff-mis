<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PlantProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cek-db', function () {
    return DB::table('m_plant')->limit(5)->get();
});

Route::get('/soal-2', function () {
    return view('pages.soal-2');
});

Route::get('/soal-1', [PlantProductController::class, 'form']);
Route::post('/store', [PlantProductController::class, 'store']);
Route::get('/soal-1-view', [PlantProductController::class, 'view']);

