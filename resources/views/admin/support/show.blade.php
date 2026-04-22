@extends('admin/include.layout')

@section('content')
<div class="container py-4">

    <!-- Page Title & Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">🎫 Ticket #{{ $ticket->id }}</h3>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Tickets
        </a>
    </div>

    <!-- Ticket Details -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">📄 Ticket Details</h5>
            <div class="row">
                <div class="col-md-6 mb-2"><strong>User:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})</div>
                <div class="col-md-6 mb-2"><strong>Service:</strong> {{ $ticket->service }}</div>
                <div class="col-md-6 mb-2"><strong>Txn ID:</strong> <code>{{ $ticket->txn_id ?? '—' }}</code></div>
                <div class="col-md-6 mb-2"><strong>Date:</strong> {{ $ticket->date ?? '—' }}</div>
                <div class="col-md-6 mb-2"><strong>Status:</strong>
                <span class="badge 
            @if($ticket->status === 'open') bg-warning text-dark
            @elseif($ticket->status === 'in_progress') bg-info text-dark
            @elseif($ticket->status === 'resolved') bg-success
            @elseif($ticket->status === 'closed') bg-secondary
            @endif">
            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
        </span>
                </div>
                <div class="col-12 mt-2">
                    <strong>Remark:</strong>
                    <p class="border rounded p-2 bg-light mt-1">{{ $ticket->remark }}</p>
                </div>
                @if($ticket->screenshot)
                <div class="col-12 mt-2">
                    <strong>📷 Screenshot:</strong><br>
                    <img src="{{ Storage::disk('s3')->url($ticket->screenshot) }}" class="img-fluid img-thumbnail mt-2" style="max-width: 400px;">
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Admin Response Form -->
    <div class="card shadow-sm mb-4 border-start border-4 border-primary">
        <div class="card-body">
            <h5 class="card-title">🛠️ Respond to Ticket</h5>
            <form method="POST" action="{{ route('admin.tickets.respond', $ticket->id) }}">
                @csrf
                <div class="mb-3">
                    <label for="response" class="form-label">Your Response</label>
                    <textarea name="response" class="form-control" rows="4" required placeholder="Write your response here..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Change Status</label>
                    <select name="status" class="form-select" required>
                        <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Submit Response</button>
            </form>
        </div>
    </div>

    <!-- Response History -->
    @if($ticket->responses->count())
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">🧾 Response History ({{ $ticket->responses->count() }})</h5>
            <ul class="list-group list-group-flush mt-3">
                @foreach($ticket->responses as $res)
                <li class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $res->admin->name }}</strong>
                            <span class="text-muted small">(ID: {{ $res->admin->id }})</span>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-secondary">{{ ucfirst($res->status) }}</span><br>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($res->action_date)->format('d M Y, h:i A') }}</small>
                        </div>
                    </div>
                    <p class="mt-2 mb-0">{{ $res->response }}</p>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

</div>
@endsection
