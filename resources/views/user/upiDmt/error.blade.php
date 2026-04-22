@extends('user/include.layout')

@section('content')

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%;">
        
        <div class="card-body text-center p-5">

            <div class="text-danger mb-3">
                <i class="fas fa-exclamation-circle fa-4x"></i>
            </div>

            <h3 class="fw-bold mb-2 text-dark">Oops! Something went wrong</h3>

            <p class="text-muted mb-4">
                {{ $error ?? 'An unexpected error occurred. Please try again later.' }}
            </p>

            <a href="{{ url()->previous() }}" class="btn btn-primary px-4 py-2">
                <i class="fas fa-arrow-left me-1"></i> Go Back
            </a>

        </div>
    </div>
</div>

@endsection
