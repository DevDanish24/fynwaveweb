@extends('user/include.layout')

@section('content')

<div class="container py-4">
    @include('user.dmtinstantpay.navbar')
    <div class="row justify-content-center mt-3">
        <div class="col-md-6 mt-3">
            <div class="card shadow-lg border-0">
                <div class="card-header py-3" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white; border: none;">
                    <h4 class="card-heading mb-0"><i class="fas fa-key me-2"></i>Enter OTP</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('rem.ppi.verifyOtp') }}" method="POST">
                        @csrf

                        <div class="form-group mb-4 text-center">
                            <label class="form-label mb-3">Enter 6-digit OTP sent to {{ $mobileNumber }}</label>
                            <div class="d-flex justify-content-center gap-2">
                                @for ($i = 1; $i <= 6; $i++)
                                    <input type="text" name="otp[]" maxlength="1" required 
                                        class="form-control text-center otp-input" 
                                        style="width: 45px; height: 45px; font-size: 20px;" 
                                        oninput="this.value = this.value.replace(/\D/g, '')" />
                                @endfor
                            </div>

                            <input type="hidden" name="referenceKey" value="{{ $referenceKey }}" />
                            <input type="hidden" name="mobileNumber" value="{{ $mobileNumber }}" />
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success mt-3" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white; border: none;">
                                Verify OTP
                            </button>
                        </div>
                    </form>

                    

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Auto-focus to next input on key input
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
</script>
@endpush
