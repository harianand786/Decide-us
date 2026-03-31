@extends('admin.layouts.admin')

@section('title', 'Quotations')
@section('page-title', 'Quotation Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>New Quotation
    </a>
</div>

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th>Client</th>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotations as $q)
                    <tr>
                        <td class="px-4">QT-{{ str_pad($q->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="fw-500">{{ $q->client_name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $q->client_email }}</div>
                        </td>
                        <td>{{ $q->event_type }}</td>
                        <td style="font-size:.85rem;">{{ $q->event_date->format('d M Y') }}</td>
                        <td class="fw-600 text-success">₹{{ number_format($q->total_amount, 2) }}</td>
                        <td>
                            @php
                                $badge = match($q->status) {
                                    'sent'     => 'bg-success',
                                    'accepted' => 'bg-primary',
                                    'declined' => 'bg-danger',
                                    default    => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badge }} rounded-pill px-2" style="font-size:.7rem;">
                                {{ ucfirst($q->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.quotations.show', $q->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.quotations.pdf', $q->id) }}" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No quotations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($quotations->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">{{ $quotations->links() }}</div>
    @endif
</div>

@endsection
