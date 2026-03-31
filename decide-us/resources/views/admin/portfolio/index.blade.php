@extends('admin.layouts.admin')

@section('title', 'Portfolio')
@section('page-title', 'Portfolio Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <form class="d-flex gap-2" method="GET">
        <select name="category" class="form-select form-select-sm" style="width:160px;" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach(['wedding' => 'Wedding', 'pre-wedding' => 'Pre-wedding', 'portraits' => 'Portraits', 'fashion' => 'Fashion'] as $value => $label)
            <option value="{{ $value }}" {{ $category === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">
        <i class="fas fa-upload me-2"></i>Upload Images
    </a>
</div>

<div class="row g-3">
    @forelse($images as $img)
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
            <div style="height:180px;overflow:hidden;background:#f1f3f9;">
                <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $img->title }}"
                    style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div class="card-body p-3">
                <div class="fw-500 mb-1" style="font-size:.9rem;">{{ $img->title ?: 'Untitled' }}</div>
                <span class="badge bg-primary rounded-pill" style="font-size:.7rem;">{{ $img->category }}</span>
            </div>
            <div class="card-footer bg-white border-0 pb-3 pt-0 px-3">
                <form action="{{ route('admin.portfolio.destroy', $img->id) }}" method="POST"
                    onsubmit="return confirm('Delete this image?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger w-100">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="fas fa-images fa-3x mb-3 opacity-25"></i>
        <p>No portfolio images yet. Upload some!</p>
    </div>
    @endforelse
</div>

@if($images->hasPages())
<div class="mt-4">{{ $images->appends(request()->query())->links() }}</div>
@endif

@endsection