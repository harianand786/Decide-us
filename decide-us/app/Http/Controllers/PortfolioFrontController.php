<?php

namespace App\Http\Controllers;

use App\Models\PortfolioImage;

class PortfolioFrontController extends Controller
{
    public function wedding()
    {
        $images = PortfolioImage::where('category', 'wedding')->latest()->get();
        return view('portfolio.wedding', compact('images'));
    }

    public function prewedding()
    {
        $images = PortfolioImage::where('category', 'pre-wedding')->latest()->get();
        return view('portfolio.prewedding', compact('images'));
    }

    public function events()
    {
        $images = PortfolioImage::where('category', 'events')->latest()->get();
        return view('portfolio.events', compact('images'));
    }

    public function fashion()
    {
        $images = PortfolioImage::where('category', 'fashion')->latest()->get();
        return view('portfolio.fashion', compact('images'));
    }

    public function portraits()
    {
        $images = PortfolioImage::where('category', 'portraits')->latest()->get();
        return view('portfolio.portraits', compact('images'));
    }
}
