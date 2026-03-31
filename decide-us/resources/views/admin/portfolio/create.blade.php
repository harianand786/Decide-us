@extends('admin.layouts.admin')

@section('title', 'Upload Portfolio Images')
@section('page-title', 'Upload Portfolio Images')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.portfolio.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card border-0 rounded-3 shadow-sm" style="max-width:640px;">
    <div class="card-body px-4 py-4">
        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-600">Select Images <span class="text-danger">*</span></label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*" required>
                <div class="form-text">You can select multiple images. Max 5MB each. JPEG, PNG, WebP supported.</div>
                @error('images.*') <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-600">Category <span class="text-danger">*</span></label>
                <select name="category" class="form-select" required>
                    @foreach(['wedding' => 'Wedding', 'pre-wedding' => 'Pre-wedding', 'portraits' => 'Portraits', 'fashion' => 'Fashion'] as $value => $label)
                    <option value="{{ $value }}" {{ old('category') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-600">Title / Caption</label>
                <input type="text" name="title" class="form-control" placeholder="Optional image title" value="{{ old('title') }}">
            </div>

            <button type="submit" class="btn btn-primary px-5">
                <i class="fas fa-upload me-2"></i>Upload Images
            </button>
        </form>
    </div>
</div>

@endsection