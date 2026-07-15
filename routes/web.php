<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ('Selamat datang di aplikasi laravel!');
});

Route::get('/hello/{name}', function ($name) {
    return 'Hello, ' . $name . '!';
});