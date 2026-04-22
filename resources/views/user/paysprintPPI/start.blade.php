@extends('user/include.layout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container d-flex align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="text-center" style="max-width: 540px; width: 100%;">
        
        {{-- ✅ Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header text-white rounded-top-4"
                 style="background: linear-gradient(135deg, #007bff, #00c6ff);">
                <h3 class="mb-0">
                    <i class="bi bi-lightning-charge-fill me-2"></i>Start Transaction
                </h3>
            </div>

            <div class="card-body p-5">
                <p class="text-muted mb-4">
                    Click the button below to initiate the transaction process.
                </p>

                {{-- Center Button --}}
                <form method="POST" action="{{ route('agent.start.submit') }}">
                    @csrf
                    <button type="submit" id="startTxnBtn" class="btn btn-lg btn-primary px-5 py-3 shadow rounded-pill">
                        <i class="bi bi-play-circle-fill me-2"></i> Start Txn
                    </button>
                </form>

                {{-- Optional small helper text --}}
                <div class="mt-3 text-muted" id="helperText" style="display:none;">
                    Initiating transaction, please wait...
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
