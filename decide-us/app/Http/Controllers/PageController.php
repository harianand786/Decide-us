<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function portfolio()
    {
        return view('pages.portfolio');
    }


    public function portfolioWedding()    { return view('portfolio.wedding'); }
    public function portfolioPrewedding() { return view('portfolio.prewedding'); }
    public function portfolioEvents()     { return view('portfolio.events'); }
    public function portfolioFashion()    { return view('portfolio.fashion'); }
    public function portfolioPortraits()  { return view('portfolio.portraits'); }

    public function contact()
    {
        return view('pages.contact');
    }
}
