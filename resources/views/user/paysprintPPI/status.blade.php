@extends('user/include.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Transaction Enquiry</h4>
                    <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">
                        ← Back
                    </a>
                </div>
                <div class="card-body p-4">

                    @php
                        // Use $result from controller
                        $status = $result['status'] ?? false;
                        $message = $result['message'] ?? 'No message';
                        $data = $result['data'] ?? [];
                    @endphp

                    {{-- Status Alert --}}
                    @if($status === true)
                        <div class="alert alert-success text-center">
                            <strong>{{ $message }}</strong>
                        </div>
                    @else
                        <div class="alert alert-danger text-center">
                            <strong>Transaction Failed</strong><br>
                            {{ $message }}
                        </div>
                    @endif

                    {{-- Transaction Details Table --}}
                    @php
                        $fields = [
                            'referenceid' => 'Reference ID',
                            'utr' => 'Transaction ID',
                            'amount' => 'Amount',
                            'netcommission' => 'Commission',
                            'transfertype' => 'Transfer Type',
                            'account' => 'Account/Mobile',
                            'txn_status' => 'Status',
                            'daterefunded' => 'Date Refunded',
                            'remarks' => 'Remarks',
                            'network' => 'Network',
                            'gst' => 'GST',
                            'discount' => 'Discount',
                            'tds' => 'TDS'
                        ];
                    @endphp

                    <table class="table table-bordered table-striped mt-3">
                        <tbody>
                            @foreach($fields as $key => $label)
                                <tr>
                                    <th>{{ $label }}</th>
                                    <td>
                                        @if($key === 'txn_status')
                                            @php
                                                $statusVal = $data[$key] ?? null;
                                            @endphp
                                            @if($statusVal == "4")
                                                <span class="badge bg-warning">Under Process</span>
                                            @elseif($statusVal == "2")
                                                <span class="badge bg-success">Success</span>
                                            @elseif($statusVal == "1")
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Failed</span>
                                            @endif
                                        @elseif($key === 'amount' && isset($data[$key]))
                                            ₹ {{ $data[$key] }}
                                        @else
                                            {{ $data[$key] ?? 'null' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="text-center mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">
                            ← Back
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
