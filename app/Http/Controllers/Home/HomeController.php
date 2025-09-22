<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    // สร้างเมธอดใหม่
    public function index()
    {
        return view('/inBound/home');
    }
}
