@extends('user/include.layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-gradient-primary text-white d-flex align-items-center py-3">
            <i class="fas fa-wallet me-2 fs-5"></i>
            <h5 class="mb-0 text-white">AEPS Settlement Request</h5>
        </div>

        <div class="card-body px-4 py-4">

            {{-- Flash Messages --}}
            @foreach (['success', 'error', 'warning', 'info'] as $msg)
                @if(session($msg))
                    <div class="alert alert-{{ $msg }} d-flex align-items-center mb-4">
                        @if($msg == 'success')
                            <i class="fas fa-check-circle me-2"></i>
                        @elseif($msg == 'error')
                            <i class="fas fa-times-circle me-2"></i>
                        @elseif($msg == 'warning')
                            <i class="fas fa-exclamation-triangle me-2"></i>
                        @elseif($msg == 'info')
                            <i class="fas fa-info-circle me-2"></i>
                        @endif
                        <div>{{ session($msg) }}</div>
                    </div>
                @endif
            @endforeach

            <form method="POST" action="{{ route('aeps.settlement.submit') }}">
                @csrf

                {{-- Editable Inputs --}}
                <div class="row g-4">
                    {{-- <div class="col-md-6">
                        <label class="form-label">Transaction Amount (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                            <input type="number" name="txnAmount" step="0.01" value="100.50" class="form-control" required placeholder="Enter amount">
                        </div>
                    </div> --}}


                    <div class="col-md-6">
                        <label class="form-label">Transaction Amount (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                            <input type="number" name="txnAmount" step="0.01" value="100.50"
                                class="form-control" required placeholder="Enter amount"
                                oninput="if(this.value && this.value.replace(/\D/g,'').length > 12) {
                                            this.value = this.value.slice(0, -1);
                                            }">
                        </div>
                    </div>


                    <div class="col-md-6">
                        <label class="form-label">Account Type</label>
                        <select name="accountType" class="form-select" required>
                            <option value="Savings" selected>Savings</option>
                            <option value="Current">Current</option>
                        </select>
                    </div>
                </div>

                {{-- Read-only / Disclaimer Info --}}
                <div class="mt-5">
                    <h6 class="text-secondary fw-semibold mb-3">
                        <i class="fas fa-info-circle me-1"></i> Account & Settlement Info
                    </h6>
                    <div class="row g-3 small text-dark">
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded border">
                                <strong>Mobile No:</strong><br>{{ session('mobile') }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded border">
                                <strong>Transaction Type:</strong><br>IMPS
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded border">
                                <strong>Account No:</strong><br>{{ session('accountNo') }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded border">
                                <strong>IFSC Code:</strong><br>{{ session('ifsc') }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded border">
                                <strong>Bank Name:</strong><br>{{ session('bankName') }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded border">
                                <strong>Account Holder Name:</strong><br>{{ session('user_name') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="mt-5">
                    <button type="submit" class="btn btn-success w-100 py-2">
                        <i class="fas fa-paper-plane me-2"></i> Submit AEPS Settlement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Auto dismiss --}}
<script>
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
@endsection
