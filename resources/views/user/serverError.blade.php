@extends('user/include.layout')

@section('content')
<div class="container d-flex flex-column justify-content-center align-items-center text-center min-vh-100">
    <img src="https://cdn-icons-png.flaticon.com/512/564/564619.png" 
         alt="Server Down" 
         class="img-fluid" 
         style="max-width: 300px;">
    <h1 class="mt-4 text-danger fw-bold">Bank Server Downtime</h1>
    <p class="text-muted">
        The bank’s server is currently down for maintenance or due to high traffic.  
        Please try again after some time.  
        We appreciate your understanding and patience.
    </p>
    <a href="{{ route('customer/dashboard') }}" class="btn btn-primary mt-3">
        Go Back to Home
    </a>
</div>
@endsection
