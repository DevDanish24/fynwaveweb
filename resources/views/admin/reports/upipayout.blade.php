@extends('admin.include.layout')

@section('content')
<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0">UPI Payout Report</h3>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- DATE FILTER -->
    <div class="row mb-3">
        <div class="col-md-3">
            <label>From Date</label>
            <input type="date" id="fromDate" class="form-control">
        </div>
        <div class="col-md-3">
            <label>To Date</label>
            <input type="date" id="toDate" class="form-control">
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="upiPayoutTable" class="table table-striped table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>UPI ID</th>
                            <th>Txn ID</th>
                            <th>UTR</th>
                            <th>Amount (₹)</th>
                            <th>Charges (₹)</th>
                            <th>Commission (₹)</th>
                            <th>TDS (₹)</th>
                            <th>Opening Bal (₹)</th>
                            <th>Closing Bal (₹)</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $txn)
                            <tr class="text-center">
                                <td>{{ $loop->iteration}}</td>
                                <td>{{ $txn->userId }}</td>
                                <td>{{ $txn->name ?? '-' }}</td>
                                <td>{{ $txn->upiId ?? '-' }}</td>
                                <td>{{ $txn->txnid ?? '-' }}</td>
                                <td>{{ $txn->utr ?? '-' }}</td>
                                <td class="fw-bold text-success">{{ number_format($txn->amount, 2) }}</td>
                                <td>{{ $txn->charges }}</td>
                                <td>{{ $txn->commission }}</td>
                                <td>{{ $txn->tds }}</td>
                                <td>{{ $txn->openingBalance }}</td>
                                <td>{{ $txn->closingBalance }}</td>
                                <td>
                                    @if($txn->status == 'success')
                                        <span class="badge bg-success">Success</span>
                                    @elseif($txn->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($txn->status == 'failed')
                                        <span class="badge bg-danger">Failed</span>
                                    @else
                                        <span class="badge bg-secondary">Unknown</span>
                                    @endif
                                </td>
                                <td class="txn-date">{{ \Carbon\Carbon::parse($txn->created_at)->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- DataTables + Export JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#upiPayoutTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'excelHtml5', className: 'btn btn-success btn-sm', title: 'UPI_Payout_Report' },
            { extend: 'csvHtml5', className: 'btn btn-info btn-sm', title: 'UPI_Payout_Report' },
            { extend: 'pdfHtml5', className: 'btn btn-danger btn-sm', title: 'UPI_Payout_Report' },
            { extend: 'print', className: 'btn btn-secondary btn-sm' }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
    });

    // Date filter
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            var min = $('#fromDate').val();
            var max = $('#toDate').val();
            var date = data[13]; // 14th column index = Created At

            if(min) { min = min.trim(); }
            if(max) { max = max.trim(); }

            if (
                (min === "" || date >= min) &&
                (max === "" || date <= max)
            ) {
                return true;
            }
            return false;
        }
    );

    $('#fromDate, #toDate').change(function() {
        table.draw();
    });
});
</script>
@endsection
