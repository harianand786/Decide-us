@extends('admin.layouts.admin')

@section('title', 'Add Project')
@section('page-title', 'Add New Project')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                    <h6 class="fw-bold mb-0">Project Details</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="client_name" class="form-control" value="{{ old('client_name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Event Type <span class="text-danger">*</span></label>
                        <select name="event_type" class="form-select" required>
                            <option value="">Select type...</option>
                            @foreach(['Wedding','Engagement','Maternity','Events','Birthday','Corporate'] as $t)
                                <option value="{{ $t }}" {{ old('event_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Event Date <span class="text-danger">*</span></label>
                        <input type="date" name="event_date" class="form-control" value="{{ old('event_date') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Project description...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 rounded-3 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                    <h6 class="fw-bold mb-0">Cover Image</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <input type="file" name="cover_image" class="form-control" accept="image/*" required>
                    <div class="form-text">Main cover photo. Max 5MB.</div>
                    @error('cover_image') <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                    <h6 class="fw-bold mb-0">Gallery Images</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                    <div class="form-text">Optional. Select multiple gallery photos. Max 5MB each.</div>
                    @error('gallery.*') <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary px-5">
            <i class="fas fa-save me-2"></i>Save Project
        </button>
    </div>
</form>

@endsection
