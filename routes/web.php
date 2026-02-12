<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
   echo 'Proyecto de supermercado. 2º de DAW';
});
