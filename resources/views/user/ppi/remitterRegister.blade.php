@extends('user/include.layout')

@section('content')

<div class="container py-4">
    @include('user.dmtinstantpay.navbar')
    <div class="row justify-content-center mt-3">
        <div class="col-md-6 mt-3">
            <div class="card shadow-lg border-0">
                @if(session('error') || isset($message))
                    <div class="alert alert-danger rounded-0 mb-0">
                        <strong>{{ session('error') ?? $message }}</strong>
                    </div>
                @endif

                <div class="card-header py-3" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white;">
                    <h4 class="card-heading mb-0"><i class="fas fa-user-plus me-2"></i>Remitter Register For PPI</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('rem.ppi.register') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" name="mobileNumber" value="{{ $mobileNumber }}" readonly hidden>
                            <div class="form-control bg-light">{{ $mobileNumber }}</div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="aadhaarNumber" class="form-label">Aadhaar Number</label>
                            <input type="text" name="aadhaarNumber" class="form-control" maxlength="12" required 
                                   placeholder="Enter 12-digit Aadhaar number"
                                   oninput="this.value = this.value.replace(/\D/g, '').slice(0, 12)" />
                        </div>
                        <div class="form-group mb-3">
                            <label for="pan" class="form-label">PAN Number</label>
                            <input type="text" name="pan" class="form-control text-uppercase" maxlength="10" required 
                                placeholder="Enter 10-character PAN (e.g., ABCDE1234F)"
                                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 10)" />
                        </div>

                        <input type="hidden" name="referenceKey" value="{{ $referenceKey }}">

                        <button type="submit" class="btn w-100 text-white" 
                                style="background: linear-gradient(to right, #0a22aa, #b62512); border: none;">
                            <i class="fas fa-check-circle me-2"></i>Register
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="text-muted mb-0"><strong>Validity:</strong> {{ $validity }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
