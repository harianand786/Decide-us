@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-white">
            <div class="stat-icon" style="background:#ede9fe;">
                <i class="fas fa-envelope-open-text" style="color:#7c3aed;"></i>
            </div>
            <div>
                <div class="stat-number text-dark">{{ $totalInquiries }}</div>
                <div class="stat-label">Total Inquiries</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-white">
            <div class="stat-icon" style="background:#dcfce7;">
                <i class="fas fa-users" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-number text-dark">{{ $totalClients }}</div>
                <div class="stat-label">Total Clients</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-white">
            <div class="stat-icon" style="background:#fef3c7;">
                <i class="fas fa-camera-retro" style="color:#d97706;"></i>
            </div>
            <div>
                <div class="stat-number text-dark">{{ $totalProjects }}</div>
                <div class="stat-label">Total Projects</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-white">
            <div class="stat-icon" style="background:#fce7f3;">
                <i class="fas fa-images" style="color:#db2777;"></i>
            </div>
            <div>
                <div class="stat-number text-dark">{{ $totalPortfolio }}</div>
                <div class="stat-label">Portfolio Images</div>
            </div>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="row g-4">
    {{-- Recent Inquiries --}}
    <div class="col-xl-7">
        <div class="card border-0 rounded-3 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-600">Recent Inquiries</h6>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th>Event Type</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentInquiries as $inquiry)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-500">{{ $inquiry->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $inquiry->email }}</div>
                                </td>
                                <td>{{ $inquiry->event_type }}</td>
                                <td style="font-size:.8rem;">{{ $inquiry->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="{{ $inquiry->status_badge }} rounded-pill px-2 py-1" style="font-size:.7rem;">
                                        {{ ucfirst(str_replace('_',' ',$inquiry->status)) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No inquiries yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Clients --}}
    <div class="col-xl-5">
        <div class="card border-0 rounded-3 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-600">Recent Clients</h6>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">Client</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentClients as $client)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-500">{{ $client->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $client->email }}</div>
                                </td>
                                <td style="font-size:.8rem;">{{ $client->phone ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center text-muted py-4">No clients yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
