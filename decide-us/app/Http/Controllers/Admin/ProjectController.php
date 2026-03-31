<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\PortfolioImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('images')->latest()->paginate(12);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name'  => 'required|string|max:255',
            'event_type'   => 'required|string|max:255',
            'event_date'   => 'required|date',
            'description'  => 'nullable|string',
            'cover_image'  => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery'      => 'nullable|array',
            'gallery.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $coverPath = $request->file('cover_image')->store('projects/covers', 'public');

        $project = Project::create([
            'client_name' => $request->client_name,
            'event_type'  => $request->event_type,
            'event_date'  => $request->event_date,
            'description' => $request->description,
            'cover_image' => $coverPath,
        ]);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $img) {
                $path = $img->store('projects/gallery', 'public');
                $project->images()->create([
                    'image_path' => $path,
                    'category'   => $request->event_type,
                ]);
            }
        }

        return redirect()->route('admin.projects.show', $project->id)
            ->with('success', 'Project created successfully!');
    }

    public function show($id)
    {
        $project = Project::with('images')->findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }

    public function destroy($id)
    {
        $project = Project::with('images')->findOrFail($id);

        // Delete gallery images
        foreach ($project->images as $img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }

        // Delete cover image
        Storage::disk('public')->delete($project->cover_image);
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
