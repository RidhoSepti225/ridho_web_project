<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GreetingsController extends Controller
{
    // Menampilkan halaman selamat datang
    public function welcome()
    {
        return "Selamat datang di aplikasi Laravel!";
    }

    // Menampilkan sapaan dengan parameter nama dan NPM
    public function greet($name, $npm)
    {
        return "Halo, $name $npm !";
    }
}