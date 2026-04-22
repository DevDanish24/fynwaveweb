@extends('user.include.layout')

@section('content')
<div class="container py-4">
    <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="{{ route('customer/dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Send Money</li>
    </ol>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

   

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header py-3" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white;">
                    <h4 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Send Money</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('rem.ppi.transaction.otp.generate') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="amount" class="form-label fw-bold">Amount (₹)</label>
                            <input type="number" name="amount" id="amount" min="100" class="form-control" placeholder="Enter amount (Min ₹100)" required>
                        </div>

                        {{-- Hidden Fields --}}
                        <input type="hidden" name="mobile" value="{{ $mobile }}">
                        <input type="hidden" name="beneName" value="{{ $beneName }}">
                        <input type="hidden" name="account" value="{{ $account }}">
                        <input type="hidden" name="ifsc" value="{{ $ifsc }}">
                        <input type="hidden" name="referenceKey" value="{{ $referenceKey }}">
                        <input type="hidden" name="beneficiaryId" value="{{ $beneficiaryId }}">

                        <button type="submit" class="btn w-100 text-white mt-2"
                            style="background: linear-gradient(to right, #0a22aa, #b62512); border: none;">
                            <i class="fas fa-rupee-sign me-2"></i>Send Money
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
