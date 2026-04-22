@extends('user/include.layout')

@section('content')
<div class="container py-4">

    {{-- Start PPI Section --}}
   <div class="card shadow mb-4 border-0">
    <div class="card-body text-center bg-success text-white rounded d-flex justify-content-center gap-3 flex-wrap">

        {{-- Start PPI --}}
        <a href="{{ route('agent.start') }}">
            <button class="btn btn-light btn-lg fw-semibold shadow-sm">
                💳 Start PPI
            </button>
        </a>

        {{-- Wallet Status --}}
        <a href="{{route('wallet-load.status.form')}}">
            <button class="btn btn-light btn-lg fw-semibold shadow-sm">
                🏦 Wallet Status
            </button>
        </a>

        {{-- Refund --}}
        <a href="{{route('refund.form')}}">
            <button class="btn btn-light btn-lg fw-semibold shadow-sm">
                💸 Refund
            </button>
        </a>

    </div>
</div>


    {{-- Filter & Export --}}
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-info text-white fw-bold">
            🔍 Filter & Export
        </div>
        <div class="card-body">
            <form class="row g-3" method="GET" action="{{ route('ppi.history') }}">
                <div class="col-md-4">
                    <input type="text" placeholder="Search by Ref ID"
                           class="form-control" name="refid" value="{{ request('refid') }}">
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="event">
                        <option value="">All Events</option>
                        <option value="PPI_STARTED" {{ request('event') == 'PPI_STARTED' ? 'selected' : '' }}>PPI_STARTED</option>
                        <option value="SUCCESS" {{ request('event') == 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                        <option value="FAILED" {{ request('event') == 'FAILED' ? 'selected' : '' }}>FAILED</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100" type="submit">
                        🔍 Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Fund Transfer Status --}}
    @isset($result)
        <div class="card shadow mb-4 border-0">
            <div class="card-header bg-{{ $result['status'] ? 'success' : 'danger' }} text-white">
                Fund Transfer Status
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <strong>{{ $result['message'] }}</strong>
                </div>
                <table class="table table-bordered table-striped">
                    <tbody>
                        @php
                            $fields = [
                                'referenceid','utr','amount','ackno','account','txn_status','remarks',
                                'gst','discount','tds','netcommission','daterefunded','refundtxnid'
                            ];
                        @endphp
                        @foreach($fields as $field)
                            <tr>
                                <th>{{ ucfirst($field) }}</th>
                                <td>
                                    @if($field == 'txn_status')
                                        @php $statusVal = $result['data'][$field] ?? null; @endphp
                                        @if($statusVal == "4") <span class="badge bg-warning">Under Process</span>
                                        @elseif($statusVal == "2") <span class="badge bg-success">Success</span>
                                        @elseif($statusVal == "1") <span class="badge bg-warning">Pending</span>
                                        @else <span class="badge bg-danger">Failed</span> @endif
                                    @elseif($field == 'amount' && isset($result['data'][$field]))
                                        ₹ {{ $result['data'][$field] }}
                                    @else
                                        {{ $result['data'][$field] ?? 'null' }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endisset

    {{-- All PPI Transactions --}}
    <div class="card shadow border-0">
        <div class="card-header bg-secondary text-white fw-bold">
            📄 All PPI Transactions
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>REF ID</th>
                        <th>EVENT</th>
                        <th>AGENT ID</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $txn)
                        @php
                            $response = json_decode($txn->response, true);
                            // Show SUCCESS only if callback/DB status is true AND API txn_status is '2'
                            if(isset($response['status']) && $response['status'] === true) {
                                // Check for txn_status in response data (from callback)
                                if(isset($response['data']['txn_status']) && $response['data']['txn_status'] == '2') {
                                    $status = 'SUCCESS';
                                } else {
                                    $status = 'PENDING';
                                }
                            } elseif(isset($response['status']) && $response['status'] === false) {
                                $status = 'FAILED';
                            } else {
                                $status = 'PENDING';
                            }
                        @endphp
                        <tr>
                            <td>{{ $txn->refid }}</td>
                            <td><span class="badge bg-dark">PPI_STARTED</span></td>
                            <td>{{ $txn->agent_id }}</td>
                            <td>
                                @if($status === 'SUCCESS')
                                    <span class="badge bg-success">SUCCESS</span>
                                @elseif($status === 'FAILED')
                                    <span class="badge bg-danger">FAILED</span>
                                @else
                                    <span class="badge bg-warning text-dark">PENDING</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($txn->created_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <form method="POST" action="{{ route('fund-transfer.check') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="refid" value="{{ $txn->refid }}">
                                    <input type="hidden" name="merchant_code" value="{{ $txn->merchant_code ?? session('username') }}">
                                    <button type="submit" class="btn btn-info btn-sm">Check Status</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
