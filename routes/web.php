<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('principal');

Route::view('/configuracion',
    'configuracion'
)->name('configuracion');

Route::view('/cuenta',
    'cuenta'
)->name('cuenta');
