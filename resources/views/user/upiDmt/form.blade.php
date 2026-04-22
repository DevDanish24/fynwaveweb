@extends('user/include.layout')

@section('title', 'UPI Payout')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                Initiate UPI Payout
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('payout.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" name="txnAmount" class="form-control" value="{{ old('txnAmount') }}" required>
                        @error('txnAmount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">UPI ID</label>
                        <input type="text" name="upiId" class="form-control" value="{{ old('upiId') }}" required>
                        @error('upiId')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Beneficiary Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Process Payout
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection