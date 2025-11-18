<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;


Route::resource('/barang', \App\Http\Controllers\BarangController::class,);