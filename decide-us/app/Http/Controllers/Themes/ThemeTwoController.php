<?php

namespace App\Http\Controllers\Themes;

use App\Http\Controllers\Controller;

class ThemeTwoController extends Controller
{
    public function home()
    {
        return view('themes.brutalism.home');
    }

    public function portfolio()
    {
        return view('themes.brutalism.portfolio');
    }

    public function about()
    {
        return view('themes.brutalism.about');
    }

    public function contact()
    {
        return view('themes.brutalism.contact');
    }
}
