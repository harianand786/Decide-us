@extends('admin.layouts.admin')

@section('title', $project->client_name . ' — Project')
@section('page-title', 'Project Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST"
        onsubmit="return confirm('Delete this project?')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i>Delete Project</button>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        @if($project->cover_image)
        <img src="{{ asset('storage/' . $project->cover_image) }}" alt="Cover"
            class="img-fluid rounded-3 shadow-sm w-100" style="object-fit:cover;max-height:280px;">
        @endif

        <div class="card border-0 rounded-3 shadow-sm mt-4">
            <div class="card-body px-4 py-4">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Client</dt>
                    <dd class="col-7 fw-500">{{ $project->client_name }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Event</dt>
                    <dd class="col-7">{{ $project->event_type }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Date</dt>
                    <dd class="col-7">{{ $project->event_date->format('d M Y') }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Gallery</dt>
                    <dd class="col-7">{{ $project->images->count() }} images</dd>
                </dl>
                @if($project->description)
                <hr>
                <p class="text-muted mb-0" style="font-size:.85rem;">{{ $project->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <h6 class="fw-bold mb-3">Gallery Images ({{ $project->images->count() }})</h6>
        <div class="row g-3">
            @forelse($project->images as $img)
            <div class="col-sm-6 col-md-4">
                <div class="rounded-3 overflow-hidden shadow-sm" style="height:160px;">
                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="Gallery"
                        style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>
            @empty
            <div class="col-12 text-muted">No gallery images.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
