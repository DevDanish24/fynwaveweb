@extends('user/include.layout')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center"> 
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white" style="background: linear-gradient(to right, #b62512, #0a22aa);">
                    <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Something Went Wrong</h4>
                </div>

                <div class="card-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 60px;"></i>
                    </div>

                    <h5 class="mb-3 text-danger">
                        {{ $errorMessage ?? 'An unexpected error has occurred.' }}
                    </h5>

                    <p class="text-muted">
                        Please check your input or try again later.
                    </p>

                    <a href="{{ url()->previous() }}" class="btn btn-outline-danger mt-3">
                        <i class="fas fa-arrow-left me-2"></i>Return to Previous Page
                    </a>
                </div>

                <div class="card-footer text-center small text-muted">
                    <i class="fas fa-info-circle me-1"></i>Need help? Contact support if this issue persists.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
