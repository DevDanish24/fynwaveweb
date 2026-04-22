@extends('user/include.layout')

@section('content')
<div class="container mt-5">
    <div class="text-center p-4 rounded shadow-sm" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white;">
        <h2 class="fw-bold mb-2">Beneficiary Registered Successfully</h2>
        <p class="mb-0 fs-5">
            You will be redirected to your <strong>Remitter Profile</strong> in 
            <span id="countdown" class="fw-bold text-warning">2</span> seconds...
        </p>
    </div>

    <div class="card shadow-lg border-0 mt-4">
        <div class="card-header bg-light border-bottom-0">
            <h4 class="mb-0 text-dark">Response Details</h4>
        </div>
        <div class="card-body text-center">
            <h3 class="text-success fw-bold mb-3">{{ $response['status'] }}</h3>
            <p class="text-muted">Thank you! We are redirecting you to continue your transaction.</p>
            <div class="spinner-border text-primary mt-3" role="status">
                <span class="visually-hidden">Redirecting...</span>
            </div>
        </div>
    </div>
</div>

{{-- Hidden Auto-Submit Form --}}
<form id="autoForm" action="{{ route('rem.ppi.login') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="mobileNumber" value="{{ $remitterMobileNumber }}">
</form>

<script>
    let countdownElement = document.getElementById('countdown');
    let timeLeft = 2;

    const countdown = setInterval(() => {
        timeLeft -= 1;
        countdownElement.textContent = timeLeft;
        if (timeLeft <= 0) {
            clearInterval(countdown);
            document.getElementById('autoForm').submit();
        }
    }, 1000);
</script>
@endsection
