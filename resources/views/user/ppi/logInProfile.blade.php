@extends('user/include.layout')

@section('content')

<div class="container py-4">
    @include('user.dmtinstantpay.navbar')
    <div class="row justify-content-center mt-3">
        <!-- Remitter Profile Section -->
        <div class="col-md-6 mt-3">
            <div class="card shadow-lg border-0">
                <div class="card-header py-3" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white; border: none;">
                    <h4 class="card-heading mb-0"><i class="fas fa-user-circle me-2"></i>Remitter Profile</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('rem.ppi.login.submit') }}" method="POST">
                        @csrf
                       <div class="form-group mb-3">
                            <label for="mobile" class="form-label">Mobile No</label>
                            <input type="text" class="form-control" id="mobile" name="mobileNumber" placeholder="Enter mobile number" required 
                                maxlength="10" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)" />
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success" style="background: linear-gradient(to right, #0a22aa, #b62512); color: white; border: none;">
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
