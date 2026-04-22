@extends('user/include.layout') 
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- ✅ Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-gradient text-white text-center rounded-top-4" 
                     style="background: linear-gradient(135deg, #007bff, #00c6ff);">
                    <h3 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Agent Registration</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('agent.register.submit') }}" class="row g-3">
                        @csrf
                        <!-- Merchant Code -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Merchant Code</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" name="merchant_code" value="{{session('username')}}" class="form-control" placeholder="Enter Merchant Code" readonly required>
                            </div>
                        </div>
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" value="{{session('user_name')}}" class="form-control" placeholder="Enter Full Name" required>
                            </div>
                        </div>
                        <!-- Mobile -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                                <input type="text" name="mobile" value="{{session('mobile')}}" class="form-control" placeholder="e.g. 9876543210" required>
                            </div>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email"  value="{{session('email')}}" class="form-control" placeholder="e.g. agent@mail.com" required>
                            </div>
                        </div>
                        <!-- PAN -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">PAN Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="pan_number" value="{{session('pan_no')}}" class="form-control" placeholder="Enter PAN Number" required>
                            </div>
                        </div>
                        <!-- Firm -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Firm Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-building"></i></span>
                                <input type="text" name="firmname" value="{{session('shop')}}"  class="form-control" placeholder="Enter Firm Name" required>
                            </div>
                        </div>
                        <!-- Address -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                                <textarea name="address"  value="{{session('address')}}" class="form-control" rows="2" placeholder="Enter Address" required></textarea>
                            </div>
                        </div>
                        <!-- Pincode -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pincode</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-pin-map"></i></span>
                                <input type="text" name="pincode"  value="{{session('pincode')}}" class="form-control" placeholder="Enter Pincode" required>
                            </div>
                        </div>
                        <!-- State -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">State</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-map"></i></span>
                                <input type="text" name="state"  value="{{session('state')}}" class="form-control" placeholder="Enter State" required>
                            </div>
                        </div>
                        <!-- Submit -->
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-lg btn-success shadow-sm">
                                <i class="bi bi-check-circle-fill me-2"></i>Register Agent
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons CDN (if not already loaded in layout) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection
