<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home', [
//         'title' => 'Home',
//     ]);
// });


Route::get('/', [App\Http\Controllers\chirpController::class, 'index'])->name('home');