@extends('user/include.layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg p-4" style="max-width: 600px; margin:auto;">
        <div class="text-center mb-3">
            <h3 class="fw-bold text-primary">Quick Pay UPI Receipt</h3>
            <p class="text-muted mb-1">{{ request()->getHost() }}</p>
            <small class="text-secondary">Printed at: {{ now()->format('Y-m-d H:i:s') }}</small>
            <hr>
        </div>

        <table class="table table-bordered">
             <tr>
                <th>UTR/Bank Reference</th>
                <td>{{ $transaction->utr ?? '-' }}</td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td>{{ $transaction->txnid ?? '-' }}</td>
            </tr>
            <tr>
                <th>Order ID</th>
                <td>{{ $transaction->orderId ?? '-' }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td>₹{{ number_format($transaction->amount, 2) }}</td>
            </tr>
            <tr>
                <th>UPI ID</th>
                <td>{{ $transaction->upiId }}</td>
            </tr>
            <tr>
                <th>Beneficiary</th>
                <td>{{ $transaction->name }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge 
                        @if($transaction->status === 'success') bg-success 
                        @elseif($transaction->status === 'failed') bg-danger 
                        @else bg-warning text-dark @endif">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Date</th>
                <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('Y-m-d H:i:s') }}</td>
            </tr>
        </table>

        <div class="text-center mt-4 d-flex justify-content-center gap-3">
            <button onclick="window.print()" class="btn btn-primary px-4">
                🖨️ Print Receipt
            </button>
            <a href="{{ route('upi.form') }}" class="btn btn-outline-secondary px-4">
                ⬅️ Back
            </a>
        </div>

        <hr>
        <div class="d-flex justify-content-between text-muted" style="font-size: 13px;">
            <div>Thank you for using FynWave</div>
            <div>Powered by FynWave</div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn { display: none !important; }
    .card {
        box-shadow: none !important;
        border: none !important;
    }
    body {
        background: #fff !important;
    }
}
</style>
@endsection
