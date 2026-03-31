@extends('admin.layouts.admin')

@section('title', 'Inquiries')
@section('page-title', 'Inquiry Management')

@section('content')

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-3 px-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold">All Inquiries</h6>

            {{-- Search + Filter --}}
            <form class="d-flex gap-2 flex-wrap" method="GET">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name / email..." value="{{ $search }}" style="width:200px;">
                <select name="status" class="form-select form-select-sm" style="width:160px;">
                    <option value="">All Statuses</option>
                    @foreach(['new','contacted','quotation_sent','booked','closed'] as $s)
                        <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-primary px-3">Filter</button>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th>Client</th>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                    <tr>
                        <td class="px-4">{{ $inquiry->id }}</td>
                        <td>
                            <div class="fw-500">{{ $inquiry->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $inquiry->email }}</div>
                        </td>
                        <td>{{ $inquiry->event_type }}</td>
                        <td>{{ $inquiry->event_date ? $inquiry->event_date->format('d M Y') : '—' }}</td>
                        <td>
                            <span class="{{ $inquiry->status_badge }} rounded-pill px-2 py-1" style="font-size:.7rem;">
                                {{ ucfirst(str_replace('_',' ',$inquiry->status)) }}
                            </span>
                        </td>
                        <td style="font-size:.8rem;">{{ $inquiry->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.inquiries.show', $inquiry->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No inquiries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($inquiries->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">
        {{ $inquiries->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
