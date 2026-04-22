@extends('user.include.layout')

@section('content')
@include('user.dmtinstantpay.navbar')

<div class="container py-4">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-lg border-0">
            <div class="card-header text-white text-center py-3" style="background: linear-gradient(to right, #0a22aa, #b62512);">
                <h4 class="mb-0"><i class="fas fa-money-check-alt me-2"></i>Send Money</h4>
            </div>

            <div class="card-body p-4">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="remitterProfileForm" action="{{ route('rem.ppi.transaction') }}" method="POST">
                    @csrf

                    {{-- Hidden Core Info --}}
                    <input type="hidden" name="mobileNumber" value="{{ $mobile }}">
                    <input type="hidden" name="referenceKey" value="{{ $referenceKey }}">
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    {{-- Account --}}
                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Account Number</label>
                        <input type="text" class="form-control" value="{{ $account }}" readonly>
                    </div>

                    {{-- Name --}}
                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Beneficiary Name</label>
                        <input type="text" class="form-control" value="{{ $beneName }}" readonly>
                        <input type="hidden" name="beneName" value="{{ $beneName }}">
                    </div>

                    {{-- IFSC --}}
                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">IFSC Code</label>
                        <input type="text" class="form-control" value="{{ $ifsc }}" readonly>
                        <input type="hidden" name="ifsc" value="{{ $ifsc }}">
                    </div>

                    {{-- Amount --}}
                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Amount</label>
                        <input type="text" class="form-control" value="{{ $amount }}" readonly>
                        <input type="hidden" name="amount" value="{{ $amount }}">
                    </div>

                    {{-- OTP --}}
                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Enter OTP</label>
                        <input type="text" class="form-control text-center" name="otp" id="otp" maxlength="6" placeholder="Enter 6-digit OTP" required>
                    </div>

                    {{-- Transfer Mode --}}
                    <div class="form-group mb-4">
                        <label class="form-label fw-bold">Transfer Mode</label>
                        <select class="form-control" name="transferMode" required>
                            <option value="">-- Select Mode --</option>
                            <option value="IMPS">IMPS</option>
                          
                        </select>
                    </div>

                    <button type="submit" class="btn w-100 text-white" style="background: linear-gradient(to right, #0a22aa, #b62512); border: none;">
                        <i class="fas fa-check-circle me-1"></i>Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Loading Overlay --}}
<div id="loadingOverlay" style="display: none; position: fixed; top: 0; left: 0; height: 100%; width: 100%; background: rgba(255,255,255,0.7); z-index: 9999; backdrop-filter: blur(4px);">
    <div class="d-flex justify-content-center align-items-center h-100">
        <div class="spinner-border text-success" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('remitterProfileForm');
        const submitBtn = form.querySelector('button[type="submit"]');
        const overlay = document.getElementById('loadingOverlay');

        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Processing... <i class="fas fa-spinner fa-spin ms-2"></i>';
            overlay.style.display = 'block';
        });

        // Geolocation fetch
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                },
                function (error) {
                    console.error("Geolocation error: ", error.message);
                    alert("Could not retrieve location. Please enable GPS.");
                }
            );
        } else {
            alert("Geolocation is not supported by your browser.");
        }
    });
</script>


@endsection
