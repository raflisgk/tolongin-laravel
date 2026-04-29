<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;

Route::get('/', function () {
    return redirect()->route('layanan.index');
});

Route::resource('layanan', LayananController::class);