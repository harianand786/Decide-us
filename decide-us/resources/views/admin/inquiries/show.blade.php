@extends('admin.layouts.admin')

@section('title', 'Inquiry #' . $inquiry->id)
@section('page-title', 'Inquiry Details')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    <h5 class="mb-0">Inquiry from {{ $inquiry->name }}</h5>
    <span class="{{ $inquiry->status_badge }} rounded-pill px-3 py-1">{{ ucfirst(str_replace('_',' ',$inquiry->status)) }}</span>
</div>

<div class="row g-4">
    {{-- Details Card --}}
    <div class="col-lg-6">
        <div class="card border-0 rounded-3 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-user me-2 text-primary"></i>Client Information</h6>
            </div>
            <div class="card-body px-4">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Name</dt>
                    <dd class="col-7 fw-500">{{ $inquiry->name }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Email</dt>
                    <dd class="col-7">{{ $inquiry->email }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Phone</dt>
                    <dd class="col-7">{{ $inquiry->phone ?? '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Event Type</dt>
                    <dd class="col-7">{{ $inquiry->event_type }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Event Date</dt>
                    <dd class="col-7">{{ $inquiry->event_date ? $inquiry->event_date->format('d M Y') : '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Message</dt>
                    <dd class="col-7">{{ $inquiry->message ?? '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal" style="font-size:.85rem;">Received</dt>
                    <dd class="col-7">{{ $inquiry->created_at->format('d M Y, h:i A') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Actions Card --}}
    <div class="col-lg-6">
        {{-- Update Status --}}
        <div class="card border-0 rounded-3 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-tag me-2 text-warning"></i>Update Status</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('admin.inquiries.status', $inquiry->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <select name="status" class="form-select">
                        @foreach(['new','contacted','quotation_sent','booked','closed'] as $s)
                            <option value="{{ $s }}" {{ $inquiry->status === $s ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ',$s)) }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-warning px-4" type="submit">Update</button>
                </form>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card border-0 rounded-3 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-bolt me-2 text-success"></i>Quick Actions</h6>
            </div>
            <div class="card-body px-4 pb-4 d-flex flex-wrap gap-2">
                @if(!$inquiry->quotation)
                    <a href="{{ route('admin.inquiries.convert', $inquiry->id) }}" class="btn btn-success">
                        <i class="fas fa-file-invoice-dollar me-1"></i> Create Quotation
                    </a>
                @else
                    <a href="{{ route('admin.quotations.show', $inquiry->quotation->id) }}" class="btn btn-outline-success">
                        <i class="fas fa-file-invoice me-1"></i> View Quotation
                    </a>
                @endif
            </div>
        </div>

        {{-- Reply Form --}}
        <div class="card border-0 rounded-3 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-reply me-2 text-primary"></i>Reply to Client</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('admin.inquiries.reply', $inquiry->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Subject</label>
                        <input type="text" name="subject" class="form-control" value="Re: Your inquiry — {{ $inquiry->event_type }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500" style="font-size:.85rem;">Message</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Write your reply..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-paper-plane me-1"></i> Send Reply
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
