<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemaController;

Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

Route::resource('mahasiswa', TemaController::class);