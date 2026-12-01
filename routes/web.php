<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('/inici');
    
});
Route::view('/inici', 'inici');
