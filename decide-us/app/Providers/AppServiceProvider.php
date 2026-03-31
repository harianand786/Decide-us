<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * Shares the active theme with ALL views — reads from cache for zero DB overhead.
     */
    public function boot(): void
    {
        // Map theme name => css file
        $themeMap = [
            'theme-classic'    => 'theme-classic.css',
            'theme-cinematic'  => 'theme-cinematic.css',
            'theme-glass'      => 'theme-glass.css',
            // Legacy support for old names
            'theme-light'      => 'theme-classic.css',
            'theme-dark'       => 'theme-cinematic.css',
            'theme-retro'      => 'theme-cinematic.css',
        ];

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                $activeTheme = \Illuminate\Support\Facades\Cache::rememberForever('active_theme', function () {
                    $setting = \App\Models\SiteSetting::where('key', 'active_theme')->first();
                    return $setting ? $setting->value : 'theme-classic';
                });

                $activeCssFile = $themeMap[$activeTheme] ?? 'theme-classic.css';

                \Illuminate\Support\Facades\View::share('activeTheme', $activeTheme);
                \Illuminate\Support\Facades\View::share('activeThemeCss', $activeCssFile);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\View::share('activeTheme', 'theme-classic');
            \Illuminate\Support\Facades\View::share('activeThemeCss', 'theme-classic.css');
        }
    }
}
