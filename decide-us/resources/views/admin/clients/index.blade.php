@extends('admin.layouts.admin')

@section('title', 'Clients')
@section('page-title', 'Client Management')

@section('content')

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td class="px-4">{{ $client->id }}</td>
                        <td class="fw-500">{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone ?? '—' }}</td>
                        <td style="font-size:.8rem;">{{ $client->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No clients yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($clients->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">{{ $clients->links() }}</div>
    @endif
</div>

@endsection
