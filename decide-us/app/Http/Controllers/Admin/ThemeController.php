<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class ThemeController extends Controller
{
    /**
     * Available themes.
     * Only 'theme-classic' affects the main website CSS via data-theme.
     * 'theme-brutalism' and 'theme-pastel' are separate full websites.
     */
    protected array $themes = [
        'theme-classic' => [
            'name'        => 'Classic Studio',
            'description' => 'The original timeless Decide-Us website.',
            'vibe'        => 'Traditional · Editorial · Serif',
            'css_file'    => 'theme-classic.css',
            'preview_url' => '/',
            'is_separate' => false,
        ],
        'theme-brutalism' => [
            'name'        => 'Monochromatic Brutalism',
            'description' => 'Stark B&W editorial brutalism — avant-garde fashion feel.',
            'vibe'        => 'Brutal · Editorial · High-Fashion',
            'css_file'    => 'theme-brutalism.css',
            'preview_url' => '/brutalism',
            'is_separate' => true,
        ],
        'theme-pastel' => [
            'name'        => 'Ethereal Pastel',
            'description' => 'Dreamy, romantic glassmorphism — perfect for weddings.',
            'vibe'        => 'Dreamy · Romantic · Glassmorphism',
            'css_file'    => 'theme-pastel.css',
            'preview_url' => '/pastel',
            'is_separate' => true,
        ],
    ];

    public function index()
    {
        $activeTheme = Cache::rememberForever('active_theme', function () {
            $setting = SiteSetting::where('key', 'active_theme')->first();
            return $setting ? $setting->value : 'theme-classic';
        });

        return view('admin.theme.index', [
            'activeTheme' => $activeTheme,
            'themes'      => $this->themes,
        ]);
    }

    public function update(Request $request)
    {
        $validThemes = implode(',', array_keys($this->themes));
        $request->validate([
            'theme' => 'required|in:' . $validThemes
        ]);

        $theme = $request->theme;

        SiteSetting::updateOrCreate(
            ['key' => 'active_theme'],
            ['value' => $theme]
        );

        Cache::forever('active_theme', $theme);

        return response()->json([
            'success'     => true,
            'message'     => 'Theme set to ' . $this->themes[$theme]['name'] . '.',
            'theme'       => $theme,
            'css_file'    => $this->themes[$theme]['css_file'],
            'preview_url' => $this->themes[$theme]['preview_url'],
            'is_separate' => $this->themes[$theme]['is_separate'],
        ]);
    }
}
