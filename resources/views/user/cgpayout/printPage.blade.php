@extends('user/include.layout')  
@section('content')

<style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 15px; }
    .card-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        font-size: 1.5rem;
        font-weight: bold;
    }
    .card-body p { font-size: 1.1rem; margin-bottom: 8px; }
    .btn {
        border-radius: 20px;
        padding: 10px 20px;
        font-size: 1rem;
    }
    @media print {
        body { background-color: white; }
        .btn { display: none; }
    }
</style>

@php
   if (!function_exists('numberToWords')) {
        function numberToWords($number) {
            $words = [
                0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
                6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
                11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
                15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
                19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
                50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
            ];

            if ($number < 21) return $words[$number];
            elseif ($number < 100) return $words[10 * floor($number / 10)] . ' ' . $words[$number % 10];
            elseif ($number < 1000) return $words[floor($number / 100)] . ' Hundred ' . numberToWords($number % 100);
            elseif ($number < 100000) return numberToWords(floor($number / 1000)) . ' Thousand ' . numberToWords($number % 1000);
        }
    }

    $txn = $responseData ?? [];
    $amountInWords = numberToWords((int)($txn['amount'] ?? 0));
@endphp

<div class="card col-md-8 mx-auto shadow-lg border-0 mt-5" id="transaction-slip">
    <div class="card-header text-center py-3 {{ isset($txn['status']) && $txn['status'] === 'Success' ? 'bg-success text-white' : 'bg-danger text-white' }}">
        <h4 class="card-heading mb-0">{{ $txn['status'] ?? 'Transaction Error' }}</h4>
    </div>

    <div class="card-body p-4">
        <div id="printableArea">
            <div class="text-center">
                <img src="{{ asset('assets/img/logos/fynwave-fav.png') }}" width="20%" alt="Logo" class="print-logo">
            </div>
            <h5 class="text-center my-3">Transaction Receipt</h5>

            @if(isset($txn['payment_id']))
                <h6><strong>Sender Details</strong></h6>
                <p><strong>Name:</strong> {{ $txn['beneficiary_name'] ?? session('user_name') }}</p>
                <p><strong>Email:</strong> {{ session('email') }} ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($txn['created_at'] ?? now())->format('d-m-Y H:i:s') }}</p>

                <h6 class="mt-4"><strong>Transaction Details</strong></h6>
                <p><strong>Payment ID:</strong> {{ $txn['payment_id'] }}</p>
                <p><strong>UTR No:</strong> {{ $txn['utr'] ?? 'N/A' }}</p>
                <p><strong>Reference ID:</strong> {{ $txn['refId'] ?? 'N/A' }}</p>
                <p><strong>Status:</strong> {{ $txn['status'] }}</p>

                <h6 class="mt-4"><strong>Transaction Summary</strong></h6>
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Amount (INR)</th>
                            <th>Charges (INR)</th>
                            <th>TDS (INR)</th>
                            <th>Total Deducted (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ number_format((float)($txn['amount'] ?? 0), 2) }}</td>
                            <td>{{ number_format((float)($txn['charge'] ?? 0), 2) }}</td>
                            <td>{{ number_format((float)($txn['tds'] ?? 0), 2) }}</td>
                            <td>{{ number_format((float)(($txn['amount'] ?? 0) + ($txn['charge'] ?? 0) + ($txn['tds'] ?? 0)), 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <p><strong>Total Amount in Words:</strong> {{ $amountInWords }} Rupees Only</p>

                <h6 class="mt-4"><strong>Bank Details</strong></h6>
                <p><strong>Bank Name:</strong> {{ $txn['bank_name'] ?? 'N/A' }}</p>
                <p><strong>Account Number:</strong> {{ $txn['acc_no'] ?? 'N/A' }}</p>
                <p><strong>IFSC Code:</strong> {{ $txn['ifsc_code'] ?? 'N/A' }}</p>
                <p><strong>Beneficiary Name:</strong> {{ $txn['beneficiary_name'] ?? 'N/A' }}</p>

                <h6 class="mt-4"><strong>Wallet Summary</strong></h6>
                <!--<p><strong>Opening Balance:</strong> ₹{{ number_format((float)($txn['opening_balance'] ?? 0), 2) }}</p>-->
                <!--<p><strong>Closing Balance:</strong> ₹{{ number_format((float)($txn['closing_balance'] ?? 0), 2) }}</p>-->

                <p class="mt-3"><em>Transaction charges are inclusive of GST.</em></p>
                <p class="text-center mt-4"><em>Note: This is a computer-generated receipt and does not require any physical signature.</em></p>

            @else
                <div class="text-center">
                    <h5 class="text-danger">Error Details</h5>
                    <p><strong>Error Message:</strong> {{ $txn['message'] ?? 'No error message provided' }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="card-footer text-center">
        <button onclick="printDiv('printableArea')" class="btn btn-primary shadow-sm">Print</button>
        <a href="{{ route('usercg.verifyForm') }}" class="btn btn-success shadow-sm">Back</a>
    </div>
</div>

<script>
    function printDiv(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

@endsection
