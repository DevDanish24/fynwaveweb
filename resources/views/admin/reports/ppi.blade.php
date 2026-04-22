@extends('admin.include.layout')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">

            {{-- 🔎 Filter Card --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">PPI Report </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('ppiReportAdmin') }}" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Agent ID</label>
                            <input type="text" name="agent_id" class="form-control"
                                   value="{{ request('agent_id') }}" placeholder="Enter Agent ID">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Reference ID</label>
                            <input type="text" name="refid" class="form-control"
                                   value="{{ request('refid') }}" placeholder="Search RefID">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Event</label>
                            <select name="event" class="form-select">
                                <option value="">All</option>
                                <option value="SUCCESS" {{ request('event') === 'SUCCESS' ? 'selected' : '' }}>Success</option>
                                <option value="FAILED" {{ request('event') === 'FAILED' ? 'selected' : '' }}>Failed</option>
                                <option value="PPI_STARTED" {{ request('event') === 'PPI_STARTED' ? 'selected' : '' }}>PPI Started</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- 📊 Report Table --}}
            <div class="card shadow-lg border-0">
                <div class="card-header  text-white">
                    <h6 class="mb-0">Transaction History</h6>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Agent ID</th>
                                <th>Ref ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                                {{-- <th>Remarks</th> --}}
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $index => $txn)
                                @php
                                    $response = json_decode($txn->response, true);
                                    $status = $response['status'] ?? false;
                                    $data = $response['data'] ?? [];
                                @endphp
                                <tr>
                                    <td>{{ $transactions->firstItem() + $index }}</td>
                                    <td>{{ $txn->agent_id }}</td>
                                    <td>{{ $txn->refid }}</td>
                                    <td>₹ {{ $data['amount'] ?? '0.00' }}</td>
                                    <td>
                                        @if($status === true)
                                            <span class="badge bg-success">Success</span>
                                        @elseif($status === false)
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Started</span>
                                        @endif
                                    </td>
                                    {{-- <td>{{ $data['remarks'] ?? '-' }}</td> --}}
                                    <td>{{ \Carbon\Carbon::parse($txn->created_at)->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No transactions found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 📑 Pagination --}}
                <div class="card-footer">
                    {{ $transactions->links() }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
