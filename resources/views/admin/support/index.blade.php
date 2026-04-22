@extends('admin/include.layout')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">🎫 Support Tickets</h3>
        <span class="text-muted small">Total: {{ $tickets->total() }}</span>
    </div>

    <!-- Filters -->
    <form method="GET" class="card shadow-sm p-3 mb-4 border-start border-4 border-primary">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">🔍 Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Txn/User/Remark">
            </div>
            <div class="col-md-2">
                <label class="form-label">📌 Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">📅 From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">📅 To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-md-2 align-self-end">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            </div>
        </div>
    </form>

    <!-- Ticket Table -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Service</th>
                    <th>Txn ID</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>
                        <strong>{{ $ticket->user->name }}</strong><br>
                        <small class="text-muted">{{ $ticket->user->email }}</small>
                    </td>
                    <td>{{ $ticket->service }}</td>
                    <td><code>{{ $ticket->txn_id ?? '—' }}</code></td>
                    <td>
                        <span class="badge 
                            @if($ticket->status == 'open') bg-warning text-dark
                            @elseif($ticket->status == 'in_progress') bg-info text-dark
                            @elseif($ticket->status == 'resolved') bg-success
                            @elseif($ticket->status == 'closed') bg-secondary
                            @endif
                        ">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </td>
                    <td>{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No tickets found matching the criteria.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-end mt-3">
        {{ $tickets->appends(request()->query())->links() }}
    </div>
</div>
@endsection
