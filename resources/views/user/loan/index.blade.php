@extends('user/include.layout')

@section('content')
<div class="container py-5">
    <h2 class="text-center fw-bold mb-5 text-primary">Apply for a Loan</h2>

    {{-- Success/Error Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong>✅ Success:</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong>❌ Error:</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Loan Types --}}
    @php
      $loanTypes = [
    ['icon' => 'bi-house', 'label' => 'Home Loan'],
    ['icon' => 'bi-car-front-fill', 'label' => 'Car Loan'],
    ['icon' => 'bi-mortarboard-fill', 'label' => 'Education Loan'],
    ['icon' => 'bi-briefcase-fill', 'label' => 'Business Loan'],
    ['icon' => 'bi-heart-pulse-fill', 'label' => 'Medical Loan'],
    ['icon' => 'bi-person-fill', 'label' => 'Personal Loan'],
    ['icon' => 'bi-box-fill', 'label' => 'Startup Loan'],
    ['icon' => 'bi-credit-card-fill', 'label' => 'Credit Card Loan'],
    ['icon' => 'bi-bank', 'label' => 'Mortgage Loan'],
    ['icon' => 'bi-receipt-cutoff', 'label' => 'Bills Finance Loan'],
];

    @endphp

    <div class="row g-4 justify-content-center">
        @foreach ($loanTypes as $loan)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="card text-center h-100 border-0 shadow loan-card"
                    style="cursor: pointer;"
                    data-bs-toggle="modal"
                    data-bs-target="#loanApplyModal"
                    data-loan="{{ $loan['label'] }}">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white mb-2 shadow"
                             style="width: 60px; height: 60px;">
                            <i class="fa-solid {{ $loan['icon'] }} fa-lg"></i>
                        </div>
                        <p class="small fw-semibold mt-1">{{ $loan['label'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Loan Apply Modal -->
<div class="modal fade" id="loanApplyModal" tabindex="-1" aria-labelledby="loanApplyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('loan.apply') }}">
            @csrf
            <div class="modal-header gradient-icon" >
                <h5 class="modal-title" id="loanApplyModalLabel">Loan Application Form</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="is_pan" id="is_pan" value="0">

                <div class="mb-3">
                    <label class="form-label">Loan Type</label>
                    <input type="text" class="form-control" id="loanType" name="loan_type" readonly required>
                </div>
                <div class="mb-3 position-relative">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="full_name" id="fullName" required>
                    <span class="valid-check-icon d-none" id="fullNameCheckIcon"><i class="bi bi-check-circle-fill text-success position-absolute top-50 end-0 translate-middle-y me-2"></i></span>
                </div>
              
                <div class="mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" class="form-control" name="mobile" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email ID</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <!-- PAN Verification -->
                <div class="mb-3 position-relative">
                    <label class="form-label">PAN Number</label>
                    <div class="input-group shadow-sm align-items-center">
                        <input type="text" name="pan" id="pan" class="form-control" maxlength="10" required>
                        {{-- <button type="button" class="btn btn-outline-primary" onclick="verifyPAN()">Verify</button> --}}
                        <span id="panCheckIcon" class="input-group-text bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimated Loan Need (₹)</label>
                    <input type="range"
                        class="form-range"
                        name="amount_slider"
                        id="loanAmountRange"
                        min="1000"
                        max="1000000"
                        step="100"
                        value="1000"
                        oninput="loanAmountOutput.value = this.value" />
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted">₹1000</small>
                        <small class="text-muted">₹1,000,000</small>
                    </div>
                    <input type="hidden" name="amount" id="hiddenLoanAmount" value="1000">
                    <div class="text-end mt-2">
                        <strong>Selected Amount: ₹<output id="loanAmountOutput">1000</output></strong>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Submit Application</button>
            </div>
        </form>
    </div>
</div>

{{-- Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.loan-card').forEach(card => {
            card.addEventListener('click', () => {
                const loanType = card.getAttribute('data-loan');
                document.getElementById('loanType').value = loanType;
            });
        });
    });
   
    function verifyPAN() {
        const panInput = document.getElementById('pan');
        const fullName = document.getElementById('fullName');
        const is_pan = document.getElementById('is_pan');
        const panCheckIcon = document.getElementById('panCheckIcon');
        // const panFailIcon = document.getElementById('panFailIcon');
        const fullNameCheckIcon = document.getElementById('fullNameCheckIcon');

        const pan = panInput.value.trim();

        if (!pan || pan.length !== 10) {
            alert('Please enter a valid 10-character PAN number.');
            return;
        }

        // Reset UI
        panCheckIcon.classList.add('d-none');
        // panFailIcon.classList.add('d-none');
        fullNameCheckIcon.classList.add('d-none');
        fullName.classList.remove('is-valid');
        panInput.classList.remove('is-valid');
        fullName.removeAttribute('readonly');
        panInput.removeAttribute('disabled');

        fetch("https://api.codegraphi.in/api/v1/validation/kyc/v1/pan_basic", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ pan })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(result => {
            const panData = result.body.result || {};

            console.log(panData);
            if (result.status === 200 && panData.name) {
                fullName.value = panData.name;
                fullName.setAttribute('readonly', 'true');
                panInput.setAttribute('disabled', 'true'); // ✅ DISABLE PAN input
                fullName.classList.add('is-valid');
                panInput.classList.add('is-valid');
                panCheckIcon.classList.remove('d-none');
                fullNameCheckIcon.classList.remove('d-none');
                panFailIcon.classList.add('d-none');
                is_pan.value = '1';
            } else {
                panFailIcon.classList.remove('d-none');
                panCheckIcon.classList.add('d-none');
                is_pan.value = '0';
                alert(result.body.message || 'Verification failed');
            }
        })
        .catch(error => {
            panFailIcon.classList.remove('d-none');
            panCheckIcon.classList.add('d-none');
            fullNameCheckIcon.classList.add('d-none');
            fullName.classList.remove('is-valid');
            fullName.removeAttribute('readonly');
            panInput.removeAttribute('disabled');
            is_pan.value = '0';
            alert('PAN verification failed. Please try again.');
        });
    }


    </script>

{{-- Custom Styling --}}
<style>
    .gradient-icon {
      background: linear-gradient(
    to right,
    #7f00ff 0%,    /* Deep Purple */
    #8a2be2 25%,   /* Blue Violet */
    #9b30ff 50%,   /* Purple */
    #ba55d3 75%,   /* Medium Orchid */
    #da70d6 100%   /* Orchid */
      );
    }
    .is-valid {
        border: 2px solid #28a745 !important;
        background-color: #f6fff7;
    }
</style>
<!-- Bootstrap Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

@endsection
