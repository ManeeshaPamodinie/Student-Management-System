<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        return view(view: 'home');
    }

    public function about()
    {
        return view(view: 'about');
    }
}
