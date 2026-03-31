@extends('admin.layouts.admin')

@section('title', $client->name)
@section('page-title', 'Client Profile')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.clients.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 rounded-3 shadow-sm text-center p-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                style="width:72px;height:72px;background:linear-gradient(135deg,#7c3aed,#c026d3);font-size:1.8rem;color:#fff;font-weight:700;">
                {{ strtoupper(substr($client->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $client->name }}</h5>
            <p class="text-muted mb-0">{{ $client->email }}</p>
            <p class="text-muted">{{ $client->phone ?? '' }}</p>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 rounded-3 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0">Inquiry History ({{ $inquiries->count() }})</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">Event</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inquiries as $inq)
                            <tr>
                                <td class="px-4">{{ $inq->event_type }}</td>
                                <td style="font-size:.8rem;">{{ $inq->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="{{ $inq->status_badge }} rounded-pill px-2 py-1" style="font-size:.7rem;">
                                        {{ ucfirst(str_replace('_',' ',$inq->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.inquiries.show', $inq->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No inquiries.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
