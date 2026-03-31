<?php

namespace App\Http\Controllers\Themes;

use App\Http\Controllers\Controller;

class ThemeThreeController extends Controller
{
    public function home()
    {
        return view('themes.pastel.home');
    }

    public function portfolio()
    {
        return view('themes.pastel.portfolio');
    }

    public function about()
    {
        return view('themes.pastel.about');
    }

    public function contact()
    {
        return view('themes.pastel.contact');
    }
}
