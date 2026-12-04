<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControladorLeerArchivos;


Route::get('/', function () {
    return view('/inici');
});

Route::view('/inici', 'inici');

Route::post('/analizar-archivo', [ControladorLeerArchivos::class, 'analizar'])->name('txt.analizar');

Route::get('/iniciarSessio', function () {
    return view('IniciarSessio');
});

Route::get('/iniciAdministracio', function () {
    return view('pantallaCapEstudis');
});

Route::get('/iniciConsergeria', function () {
    return view('pantallaConsergeria');
});