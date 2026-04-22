@extends('user/include.layout')


@section('content')

<style>
    .custom-container {
        width: 550px; /* default large view */
    }

    @media (max-width: 768px) {
        .custom-container {
            width: 320px; /* mobile view */
        }
    }
</style>


<div class="container py-5 custom-container">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create Support Ticket</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('ticket.submit') }}" enctype="multipart/form-data">
                @csrf

                <!-- Service Dropdown -->
                <div class="mb-3">
                    <label for="service" class="form-label">Select Service</label>
                    <select name="service" id="service" required class="form-select">
                        <option value="">-- Select a Service --</option>
                        @foreach([
                            'AEPS', 'DMT', 'BBPS', 'PAYOUT', 'RECHARGE',
                            'Broadband', 'Cable TV', 'Clubs & Associations', 'Credit Card', 'Donation',
                            'DTH', 'Education Fee', 'Electricity', 'Electricity (Prepaid)',
                            'FASTag Recharge', 'Gas (LPG Cylinder)', 'Gas (PNG)',
                            'Hospital & Pathology', 'Housing Society', 'Insurance',
                            'Landline', 'Loan EMI', 'Mobile (Postpaid)', 'Mobile (Prepaid)',
                            'Municipal Taxes', 'National Pension Scheme (NPS)', 'NCMC Recharge',
                            'Recurring Deposit', 'Rental', 'Subscription', 'Water'
                        ] as $service)
                            <option value="{{ $service }}">{{ $service }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Transaction ID -->
                <div class="mb-3">
                    <label for="txn_id" class="form-label">Transaction ID</label>
                    <input type="text" name="txn_id" id="txn_id" class="form-control" placeholder="Enter Transaction ID">
                </div>

                <!-- Remark -->
                <div class="mb-3">
                    <label for="remark" class="form-label">Remark</label>
                    <textarea name="remark" id="remark" rows="4" class="form-control" placeholder="Enter your issue or message..."></textarea>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" name="date" id="date" class="form-control">
                </div>

                <!-- Screenshot Upload -->
                <div class="mb-3">
                    <label for="screenshot" class="form-label">Attach Screenshot (optional)</label>
                    <input type="file" name="screenshot" id="screenshot" accept="image/*" class="form-control">
                </div>

                <!-- Submit -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
