@extends('user/include.layout')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">Quick Pay Dashboard</h1>

    {{-- Session message --}}
    @if(session('message'))
    <div class="alert 
        @if(session('status') == 'success') alert-success 
        @elseif(session('status') == 'failed') alert-danger 
        @else alert-warning @endif">
        <strong>{{ ucfirst(session('status')) }}:</strong> {{ session('message') }}
        <br><small>Order ID: {{ session('orderId') }}</small>
    </div>
    @endif

    <div class="row mb-4">
        {{-- Initiate Payout --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Initiate UPI Transfer
                </div>
                <div class="card-body">
                    <form id="upiForm" action="{{ route('upi.send') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">UPI ID</label>
                            <input type="text" id="upiId" name="upiId" class="form-control" required placeholder="Enter UPI ID">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Beneficiary Name</label>
                            <div class="position-relative">
                                <input type="text" id="beneficiaryName" name="name" class="form-control"  required placeholder="Fetching name...">
                                <div id="nameLoader" style="display:none; position:absolute; top:50%; right:10px; transform:translateY(-50%);">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                                <small id="upiError" class="text-danger" style="display:none;">Invalid UPI ID</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" class="form-control" required placeholder="Enter amount">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send</button>
                    </form>
                    <div id="payoutResponse" class="mt-3 alert d-none"></div>
                </div>
            </div>
        </div>

        {{-- Check Payout Status --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    Check PayNow Transaction Status
                </div>
                <div class="card-body">
                    <form id="statusForm" action="{{ route('upi.status') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Order ID</label>
                            <input type="text" name="order_id" class="form-control" required placeholder="Enter Order ID">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Check Status</button>
                    </form>
                    <div id="statusResponse" class="mt-3 alert d-none"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaction History --}}
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Transaction History</span>
            <div class="mt-3">
                <a class="btn btn-outline-primary btn-sm" href="{{ route('upi.export', ['type' => 'csv']) }}">Export CSV</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('upi.export', ['type' => 'xlsx']) }}">Export Excel</a>
                <a class="btn btn-outline-danger btn-sm" href="{{ route('upi.export', ['type' => 'pdf']) }}">Export PDF</a>
            </div>
        </div>
        <div class="card-body">
            <div id="exportButtons" class="mb-3 text-end"></div>
            <table class="table table-bordered table-hover" id="transactionTable" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Txn ID / Order ID</th>
                        <th>Amount</th>
                        <th>UPI ID</th>
                        <th>Beneficiary Name</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction as $i => $t)
                        <tr data-id="{{ $t->id }}">
                            <td>{{ $i+1 }}</td>
                            <td>
                                <div class="txnid">{{ $t->txnid ?? '-' }}</div>
                                <small class="text-muted orderid">{{ $t->orderId ?? '-' }}</small><br>
                                <small class="text-muted orderid">UTR-{{ $t->utr ?? '-' }}</small>
                            </td>
                            <td>{{ number_format((float)$t->amount, 2) }}</td>
                            <td>{{ $t->upiId }}</td>
                            <td>{{ $t->name }}</td>
                            <td>
                                <span class="badge 
                                    @if($t->status === 'success') bg-success 
                                    @elseif($t->status === 'failed') bg-danger 
                                    @else bg-warning text-dark @endif">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($t->created_at)->format('Y-m-d H:i:s') }}</td>
                            <td>
                                <a href="{{ route('upi.receipt', $t->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                    View Receipt
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- DataTables + Buttons CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

{{-- jQuery + DataTables + Buttons --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
let timeout;
document.getElementById("upiId").addEventListener("keyup", function () {
    const upiId = this.value.trim();
    const nameInput = document.getElementById("beneficiaryName");
    const loader = document.getElementById("nameLoader");
    const errorMsg = document.getElementById("upiError");

    nameInput.value = "";
    errorMsg.style.display = "none";

    if (upiId.length < 5) return;

    clearTimeout(timeout);
    timeout = setTimeout(() => {
        loader.style.display = "inline-block";

        fetch("{{ route('verify.upi1') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ upiId: upiId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.statuscode === "TXN" && data.data && data.data.payee) {
                nameInput.value = data.data.payee.name;
            } else {
                nameInput.value = "";
                errorMsg.style.display = "block";
            }
        })
        .catch(err => {
            console.error(err);
            nameInput.value = "";
            errorMsg.style.display = "block";
        })
        .finally(() => {
            loader.style.display = "none";
        });
    }, 500);
});

$(function () {
    const table = $('#transactionTable').DataTable({
        order: [[6, 'desc']],
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copyHtml5', className: 'btn btn-secondary btn-sm', title: 'UPI_Transactions' },
            { extend: 'csvHtml5', className: 'btn btn-outline-primary btn-sm', title: 'UPI_Transactions' },
            { extend: 'excelHtml5', className: 'btn btn-outline-success btn-sm', title: 'UPI_Transactions' },
            { extend: 'pdfHtml5', className: 'btn btn-outline-danger btn-sm', title: 'UPI_Transactions', orientation: 'landscape', pageSize: 'A4' },
            { extend: 'print', className: 'btn btn-outline-dark btn-sm', title: 'UPI Transactions' }
        ],
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']]
    });
    table.buttons().container().appendTo('#exportButtons');
});

// Disable button + spinner on submit (normal form submit)
document.addEventListener("DOMContentLoaded", function() {
    const upiForm = document.getElementById('upiForm');
    const submitBtn = upiForm.querySelector('button[type="submit"]');

    upiForm.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...`;
    });
});

// Escape HTML
function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (m) {
        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];
    });
}
</script>

{{-- Payment Status Modal --}}
<div class="modal fade" id="paymentStatusModal" tabindex="-1" aria-labelledby="paymentStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header 
        @if(session('status') == 'success') bg-success text-white 
        @elseif(session('status') == 'failed') bg-danger text-white 
        @else bg-warning text-dark @endif rounded-top">
        <h5 class="modal-title d-flex align-items-center" id="paymentStatusModalLabel">
          @if(session('status') == 'success')
            <span class="me-2">&#10004;</span> Payment Successful
          @elseif(session('status') == 'failed')
            <span class="me-2">&#10060;</span> Payment Failed
          @else Payment Status @endif
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center py-4">
        <p class="fs-6">{{ session('message') }}</p>
        @if(session('orderId'))
        <p class="mb-2"><strong>Order ID:</strong> <span id="orderIdText">{{ session('orderId') }}</span></p>
        <button class="btn btn-outline-primary btn-sm mb-2" onclick="copyOrderId()">Copy Order ID</button>
        @endif
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn 
          @if(session('status') == 'success') btn-success 
          @elseif(session('status') == 'failed') btn-danger 
          @else btn-secondary @endif" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- Trigger Modal --}}
@if(session('message'))
<script>
document.addEventListener("DOMContentLoaded", function(){
    var paymentModal = new bootstrap.Modal(document.getElementById('paymentStatusModal'));
    paymentModal.show();
});

// Copy Order ID Function
function copyOrderId(){
    const orderId = document.getElementById('orderIdText').innerText;
    navigator.clipboard.writeText(orderId).then(() => {
        alert('Order ID copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy Order ID.');
    });
}
</script>
@endif

{{-- Modal CSS --}}
<style>
#paymentStatusModal .modal-header span {
    font-size: 1.5rem;
    animation: bounce 0.5s ease;
}
@keyframes bounce {
    0% { transform: scale(0.5); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}
</style>

@endsection
