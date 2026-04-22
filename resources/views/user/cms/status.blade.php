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

                    @if($response['status'] === true)
                        <div class="alert alert-success text-center">
                            <strong>{{ $response['message'] }}</strong>
                        </div>
                    @else
                        <div class="alert alert-danger text-center">
                            <strong>Transaction Failed</strong><br>
                            {{ $response['message'] ?? 'Something went wrong' }}
                        </div>
                    @endif

                    <table class="table table-bordered table-striped mt-3">
                        <tbody>
                            <tr>
                                <th>Reference ID</th>
                                <td>{{ $response['data']['refid'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Transaction ID</th>
                                <td>{{ $response['data']['txnid'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Amount</th>
                                <td>₹ {{ $response['data']['amount'] ?? '0.00' }}</td>
                            </tr>
                            <tr>
                                <th>Commission</th>
                                <td>{{ $response['data']['commission'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Transfer Type</th>
                                <td>{{ $response['data']['transfertype'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Mobile</th>
                                <td>{{ $response['data']['mobile'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($response['data']['status'] == "2")
                                        <span class="badge bg-success">Success</span>
                                    @elseif($response['data']['status'] == "1")
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Date Added</th>
                                <td>{{ $response['data']['dateadded'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Remarks</th>
                                <td>{{ $response['data']['remarks'] ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Network</th>
                                <td>{{ $response['data']['network'] ?? '-' }}</td>
                            </tr>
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