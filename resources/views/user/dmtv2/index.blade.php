@extends('user/include.layout')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center mt-3">
        <!-- Remitter Profile Section -->
        <div class="col-md-6 mt-3">
            <div class="card shadow-lg border-0">
                <div class="card-header py-3">
                    <h4 class="card-heading mb-0"><i class="fas fa-user-circle me-2"></i>Remitter Profile</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('dmtv2.checkSender') }}" method="POST">
                        @csrf
                       <div class="form-group mb-3">

                            <label for="mobile" class="form-label">Mobile No</label>
                            <input type="text" class="form-control" id="mobile" name="senderMobileNumber" placeholder="Enter mobile number" required 
                                maxlength="10" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)" />
                        </div>
                            <input type="text" value="SenderDetails " name="senderDetails" hidden>
                            <div class="form-group mb-3">
                               <select name="txnType" id="senderName" class="form-select" required>
                                   <option value="">Select Txn Type</option>
                                   <option value="IMPS">IMPS</option>
                                   <option value="NEFT">NEFT</option>
                               </select>
                            </div>
                            <div class="form-group mb-3">
                                <select name="bankId" id="senderAccount" class="form-select" required>
                                    <option value="">Select Bank</option>
                                    <option value="ARTL">Airtel</option>
                                    <option value="FINO">FINO</option>
                                </select>
                            </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-success">
                                <i class="me-2"></i>Submit
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- Latest Transactions Section -->
       
    </div>
</div>

@endsection
