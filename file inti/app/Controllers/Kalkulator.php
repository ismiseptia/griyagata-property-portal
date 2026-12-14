<?php

namespace App\Controllers;

class Kalkulator extends BaseController
{
    public function index()
    {
        // Ganti 'kalkulator_view' dengan nama file .php yang ada di folder app/Views
        return view('kalkulator_kpr');
    }
    
}