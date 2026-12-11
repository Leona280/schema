<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda');
    }

    public function pilihPeran()
    {
        return view('pilih-peran');
    }
}
