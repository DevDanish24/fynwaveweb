@extends('user/include.layout')

@section('content')

<div class="container py-4">
    @include('user.dmtinstantpay.navbar')
    <div class="row justify-content-center mt-3">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">

                @if($message)
                    <div class="alert alert-danger rounded-0 mb-0">
                        <strong>{{ $message }}</strong>
                    </div>
                @endif

                <div class="card-header py-3" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white;">
                    <h4 class="card-heading mb-0"><i class="fas fa-check-double me-2"></i>Remitter Registration Verify</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('rem.ppi.register.verify') }}" method="POST" id="otpForm">
                        @csrf

                        <input type="hidden" name="mobileNumber" value="{{ $mobileNumber }}" />
                        <input type="hidden" name="referenceKey" value="{{ $referenceKey ?? '' }}" />
                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">

                        <div class="form-group mb-4 text-center">
                            <label class="form-label mb-3">Enter 6-digit OTP sent to {{ $mobileNumber }}</label>
                            <div class="d-flex justify-content-center gap-2">
                                @for ($i = 0; $i < 6; $i++)
                                    <input type="text" name="otp[]" maxlength="1" required
                                           class="form-control text-center otp-input"
                                           style="width: 45px; height: 45px; font-size: 20px;"
                                           oninput="this.value = this.value.replace(/\D/g, '')" />
                                @endfor
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 text-white mt-2"
                                style="background: linear-gradient(to right, #0a22aa, #b62512); border: none;">
                            <i class="fas fa-check-circle me-2"></i>Verify & Register
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="text-muted"><strong>Validity:</strong> {{ $validity ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // Auto-focus OTP inputs
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            if (input.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    // Auto-get location
    window.addEventListener('load', () => {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    document.getElementById("latitude").value = position.coords.latitude;
                    document.getElementById("longitude").value = position.coords.longitude;
                },
                function (error) {
                    console.error("Geolocation error:", error.message);
                    alert("Please enable location access to continue.");
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    });

    // Prevent submit if location is not available
    document.getElementById('otpForm').addEventListener('submit', function(e) {
        const lat = document.getElementById("latitude").value;
        const long = document.getElementById("longitude").value;

        if (!lat || !long) {
            e.preventDefault();
            alert("Location is required. Please allow location access and try again.");
        }
    });
</script>

@endsection


