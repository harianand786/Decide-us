<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Client;
use App\Models\Project;
use App\Models\PortfolioImage;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInquiries    = Inquiry::count();
        $totalClients      = Client::count();
        $totalProjects     = Project::count();
        $totalPortfolio    = PortfolioImage::count();

        $recentInquiries   = Inquiry::latest()->take(5)->get();
        $recentClients     = Client::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalInquiries',
            'totalClients',
            'totalProjects',
            'totalPortfolio',
            'recentInquiries',
            'recentClients'
        ));
    }
}
