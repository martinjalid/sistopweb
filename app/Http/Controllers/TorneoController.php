<?php

namespace App\Http\Controllers;

class TorneoController extends Controller
{
    public function index()
    {
        return view('torneo.fifa');
    }
}
