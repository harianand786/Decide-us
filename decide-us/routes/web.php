<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\PortfolioFrontController;

// ─── Frontend Routes ────────────────────────────────────────────────
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/wedding',    [PortfolioFrontController::class, 'wedding'])->name('portfolio.wedding');
Route::get('/portfolio/prewedding', [PortfolioFrontController::class, 'prewedding'])->name('portfolio.prewedding');

Route::get('/portfolio/fashion',    [PortfolioFrontController::class, 'fashion'])->name('portfolio.fashion');
Route::get('/portfolio/portraits',  [PortfolioFrontController::class, 'portraits'])->name('portfolio.portraits');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/inquiry-submit', [InquiryController::class, 'store'])->name('inquiry.store');

// ─── Admin Auth (Public) ─────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// ─── Admin Protected Routes ──────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', fn() => redirect()->route('admin.dashboard'));

    // Inquiries
    Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{id}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
    Route::post('/inquiries/{id}/reply', [AdminInquiryController::class, 'sendReply'])->name('inquiries.reply');
    Route::post('/inquiries/{id}/status', [AdminInquiryController::class, 'updateStatus'])->name('inquiries.status');
    Route::get('/inquiries/{id}/convert', [AdminInquiryController::class, 'convertToQuotation'])->name('inquiries.convert');

    // Quotations
    Route::get('/quotations', [QuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/create', [QuotationController::class, 'create'])->name('quotations.create');
    Route::post('/quotations', [QuotationController::class, 'store'])->name('quotations.store');
    Route::get('/quotations/{id}', [QuotationController::class, 'show'])->name('quotations.show');
    Route::get('/quotations/{id}/pdf', [QuotationController::class, 'downloadPdf'])->name('quotations.pdf');
    Route::post('/quotations/{id}/send', [QuotationController::class, 'sendEmail'])->name('quotations.send');

    // Portfolio
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/portfolio/upload', [PortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/portfolio', [PortfolioController::class, 'store'])->name('portfolio.store');
    Route::delete('/portfolio/{id}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');

    // Theme Settings
    Route::get('/theme', [\App\Http\Controllers\Admin\ThemeController::class, 'index'])->name('theme.index');
    Route::post('/theme/update', [\App\Http\Controllers\Admin\ThemeController::class, 'update'])->name('theme.update');

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Clients
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/{id}', [ClientController::class, 'show'])->name('clients.show');
});

// ─── Theme 2: Monochromatic Brutalism ─────────────────────────────────
Route::prefix('brutalism')->name('brutalism.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Themes\ThemeTwoController::class, 'home'])->name('home');
    Route::get('/portfolio', [\App\Http\Controllers\Themes\ThemeTwoController::class, 'portfolio'])->name('portfolio');
    Route::get('/about', [\App\Http\Controllers\Themes\ThemeTwoController::class, 'about'])->name('about');
    Route::get('/contact', [\App\Http\Controllers\Themes\ThemeTwoController::class, 'contact'])->name('contact');
});

// ─── Theme 3: Ethereal Pastel ──────────────────────────────────────────
Route::prefix('pastel')->name('pastel.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Themes\ThemeThreeController::class, 'home'])->name('home');
    Route::get('/portfolio', [\App\Http\Controllers\Themes\ThemeThreeController::class, 'portfolio'])->name('portfolio');
    Route::get('/about', [\App\Http\Controllers\Themes\ThemeThreeController::class, 'about'])->name('about');
    Route::get('/contact', [\App\Http\Controllers\Themes\ThemeThreeController::class, 'contact'])->name('contact');
});

