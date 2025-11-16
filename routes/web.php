<?php

use Illuminate\Support\Facades\Route;

/*
Route::get('/', function () {
    return view('welcome');
});



Route::match(['get', 'post'], 'checkout/{any}', function () {
    return view('landing');
})->where('any', '.*');
*/

Route::get('/{any}', function () {
    return view('landing');
})->where('any', '.*');
