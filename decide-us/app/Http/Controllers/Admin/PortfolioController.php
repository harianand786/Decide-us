<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $images   = PortfolioImage::when($category, fn($q) => $q->where('category', $category))
            ->latest()
            ->paginate(20);
        return view('admin.portfolio.index', compact('images', 'category'));
    }

    public function create()
    {
        return view('admin.portfolio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images'     => 'required|array|min:1',
            'images.*'   => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'category'   => 'required|in:wedding,pre-wedding,portraits,fashion',
            'title'      => 'nullable|string|max:255',
        ]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('portfolio', 'public');
            PortfolioImage::create([
                'image_path' => $path,
                'category'   => $request->category,
                'title'      => $request->title,
            ]);
        }

        return redirect()->route('admin.portfolio.index')
            ->with('success', count($request->file('images')) . ' image(s) uploaded successfully!');
    }

    public function destroy($id)
    {
        $image = PortfolioImage::findOrFail($id);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Image deleted successfully.');
    }
}
