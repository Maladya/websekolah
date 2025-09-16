<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EskulController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [EskulController::class, 'index']);