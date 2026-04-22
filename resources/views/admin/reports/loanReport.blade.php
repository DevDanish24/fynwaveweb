@extends('admin/include.layout')

@section('content')
<div class="container-fluid px-4">
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('customer/dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Loan Apply</li>
    </ol>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-5">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(to right, #2270B3, #474747); color: white; border: none;">
            <h3 class="text-white mb-0">Loan Application History</h3>
            <button id="exportExcel" class="btn btn-success" style="background-color: #2270B3 ;">Export to Excel</button>
        </div>
        <div class="card-body">
            <form method="GET" class="row mb-4">
                <div class="col-md-5">
                    <label for="start_date">Start Date & Time</label>
                    <input type="datetime-local" id="start_date" name="start_date"
                        value="{{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('Y-m-d\TH:i') : '' }}"
                        class="form-control">
                </div>
                <div class="col-md-5">
                    <label for="end_date">End Date & Time</label>
                    <input type="datetime-local" id="end_date" name="end_date"
                        value="{{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('Y-m-d\TH:i') : '' }}"
                        class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: linear-gradient(to right, #0a22aa, #b62512);">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table id="loanTable" class="table table-bordered table-striped text-sm">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Loan Type</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>PAN No</th>
                            <th>Amount</th>
                            <th>Retailer Name</th>
                            <th>Retailer ID</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $app)
                            <tr>
                                <td>{{ $app->id }}</td>
                                <td>{{ $app->loan_type }}</td>
                                <td>{{ $app->full_name }}</td>
                                <td>{{ $app->email }}</td>
                                <td>{{ $app->mobile }}</td>
                                <td>{{ $app->pan_no }}</td>
                                <td>₹{{ number_format($app->amount, 2) }}</td>
                                <td>{{ $app->retailer_name ?? 'N/A' }}</td>
                                <td>{{ $app->retailer_id ?? 'N/A' }}</td>
                                <td>{{ $app->created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">No loan applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Excel Export --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    document.getElementById("exportExcel").addEventListener("click", function () {
        let table = document.getElementById("loanTable");
        let wb = XLSX.utils.book_new();
        let ws = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, "Loan_Applications");
        XLSX.writeFile(wb, "loan_applications.xlsx");
    });
</script>
@endsection
