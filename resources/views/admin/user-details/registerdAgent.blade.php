@extends('admin/include.layout')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Registered Agents</h2>

    {{-- Search Form --}}
    <form method="GET" action="{{ route('registeredAgents') }}" class="mb-3">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" 
                       placeholder="Search by Name, Email, Mobile" 
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('registeredAgents') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </div>
    </form>

    {{-- Agent Table --}}
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table">
                    <tr>
                        <th>#</th>
                        <th>Merchant Code</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>PAN Number</th>
                        <th>Firm Name</th>
                        <th>Address</th>
                        <th>Pincode</th>
                        <th>State</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agents as $index => $agent)
                        <tr>
                            <td>{{ $agents->firstItem() + $index }}</td>
                            <td>{{ $agent->merchant_code }}</td>
                            <td>{{ $agent->name }}</td>
                            <td>{{ $agent->mobile }}</td>
                            <td>{{ $agent->email }}</td>
                            <td>{{ $agent->pan_number }}</td>
                            <td>{{ $agent->firmname }}</td>
                            <td>{{ $agent->address }}</td>
                            <td>{{ $agent->pincode }}</td>
                            <td>{{ $agent->state }}</td>
                            <td>{{ \Carbon\Carbon::parse($agent->created_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">No agents registered yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $agents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
