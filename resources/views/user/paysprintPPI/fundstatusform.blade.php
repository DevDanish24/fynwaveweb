@extends('user/include.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Refund Transaction --}}
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Refund Transaction</h4>
                    <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">← Back</a>
                </div>
                <div class="card-body p-4">

                    {{-- Refund Form --}}
                    <form action="{{ route('refund') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Reference ID</label>
                            <input type="text" name="referenceid" class="form-control"  value="{{ old('refid', $refId ?? request('refid') ?? 'N/A') }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Merchant Code</label>
                            <input type="text" name="merchant_code" class="form-control" value="{{session('username')}}"  required>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-success w-100">Request Refund</button>
                        </div>
                    </form>

                    {{-- Refund Result --}}
                    @isset($result)
                        @php
                            $status = $result['status'] ?? false;
                            $message = $result['message'] ?? 'No message';
                            $data = $result['data'] ?? [];
                        @endphp

                        {{-- Status Alert --}}
                        <div class="alert mt-3 {{ $status === true ? 'alert-success' : 'alert-danger' }} text-center">
                            <strong>{{ $message }}</strong>
                        </div>

                        {{-- Refund Details Table --}}
                        @if(!empty($data))
                        <table class="table table-bordered table-striped mt-2">
                            <tbody>
                                <tr><th>Reference ID</th><td>{{ $data['referenceid'] ?? 'null' }}</td></tr>
                                <tr><th>Refund Status</th><td>{{ $data['status'] ?? 'null' }}</td></tr>
                                <tr><th>Amount</th><td>{{ $data['amount'] ?? 'null' }}</td></tr>
                                <tr><th>Remarks</th><td>{{ $data['remarks'] ?? 'null' }}</td></tr>
                                <tr><th>Refund Transaction ID</th><td>{{ $data['refundtxnid'] ?? 'null' }}</td></tr>
                            </tbody>
                        </table>
                        @endif

                        {{-- OTP Verification Form --}}
                        @if(!empty($data['stateresp']) && $data['stateresp'] === 'OTP_PENDING')
                        <form action="{{ route('refund.verify.otp') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="referenceid" value="{{ $referenceId }}">
                            <input type="hidden" name="merchant_code" value="{{ $merchantCode }}">
                            <input type="hidden" name="stateresp" value="{{ $data['stateresp'] }}">
                            <div class="mb-3">
                                <label class="form-label">Enter OTP</label>
                                <input type="text" name="otp" class="form-control" placeholder="Enter OTP" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Verify OTP</button>
                        </form>
                        @endif
                    @endisset

                    {{-- Back Button --}}
                    {{-- <div class="text-center mt-3">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">← OK</a>
                    </div> --}}

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
