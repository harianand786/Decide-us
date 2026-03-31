@extends('admin.layouts.admin')

@section('title', 'Projects')
@section('page-title', 'Project Management')

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Project
    </a>
</div>

<div class="row g-4">
    @forelse($projects as $project)
    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
            @if($project->cover_image)
            <div style="height:200px;overflow:hidden;">
                <img src="{{ asset('storage/' . $project->cover_image) }}" alt="Cover"
                    style="width:100%;height:100%;object-fit:cover;">
            </div>
            @else
            <div class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                <i class="fas fa-camera fa-3x text-muted opacity-25"></i>
            </div>
            @endif
            <div class="card-body">
                <div class="fw-bold mb-1">{{ $project->client_name }}</div>
                <div class="text-muted mb-2" style="font-size:.8rem;">
                    <i class="fas fa-tag me-1"></i>{{ $project->event_type }}
                    &nbsp;•&nbsp;
                    <i class="fas fa-calendar me-1"></i>{{ $project->event_date->format('d M Y') }}
                </div>
                <div class="text-muted" style="font-size:.8rem;">
                    <i class="fas fa-images me-1"></i>{{ $project->images_count }} gallery image(s)
                </div>
            </div>
            <div class="card-footer bg-white border-0 pb-3 pt-0 px-3 d-flex gap-2">
                <a href="{{ route('admin.projects.show', $project->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="fas fa-eye me-1"></i> View
                </a>
                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST"
                    onsubmit="return confirm('Delete this project and all its images?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="fas fa-camera-retro fa-3x mb-3 opacity-25"></i>
        <p>No projects yet.</p>
    </div>
    @endforelse
</div>

@if($projects->hasPages())
<div class="mt-4">{{ $projects->links() }}</div>
@endif

@endsection
