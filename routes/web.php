<?php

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

Route::get('/home', function () {
    return view('home');
});

Route::get('/', function () {
    return view('purlstudios');
});
Route::get('/how-works', function () {
    return view('how-works');
})->name('how-works');
Route::get('/capabilities', function () {
    return view('capabilities');
})->name('capabilities');
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');
