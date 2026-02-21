<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PopulasiController extends Controller
{
    public function index()
    {
        return view('populasi.index'); // pastikan file view ada
    }
}