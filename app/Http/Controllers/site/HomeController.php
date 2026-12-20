<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('site.home.index');
    }
    public function check()
    {
        return view('site.check.index');
    }

    public function register()
    {
        return view('site.register.index');
    }
}
