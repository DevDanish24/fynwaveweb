@extends('user/include.layout')

@section('content')

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Register Beneficiary</h4>
            <a href="javascript:history.back()" class="btn btn-light btn-sm">← Back</a>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success mx-3 mt-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mx-3 mt-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="card-body">
            <form action="{{ route('add.beneStore') }}" method="POST" onsubmit="return checkVerification()">
                @csrf

                <div class="mb-3">
                    <label for="benename" class="form-label">Beneficiary Name</label>
                    <input type="text" name="benename" id="benename" value="{{ old('benename') }}" class="form-control" placeholder="Enter beneficiary name">
                    @error('benename')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="beneMobile" class="form-label">Beneficiary Mobile No</label>
                    <input type="text" name="beneMobile" id="beneMobile" value="{{ old('beneMobile') }}" class="form-control" placeholder="Enter Mobile No">
                    @error('beneMobile')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="accno" class="form-label">Account Number</label>
                    <input type="text" name="accno" id="accno" value="{{ old('accno') }}" class="form-control" placeholder="Enter account number">
                    @error('accno')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Bank Search Input --}}
                <div class="mb-3 position-relative">
                    <label for="bank-search" class="form-label">Select Bank</label>
                    <input type="text" id="bank-search" oninput="filterBanks()" onclick="toggleBankDropdown()" class="form-control" placeholder="Search bank...">

                    <div id="bank-dropdown" class="bg-white border rounded mt-1 position-absolute w-100 shadow overflow-auto" 
                         style="max-height: 200px; z-index: 1000; display: none;">
                        @foreach($responseData['data'] as $bank)
                            <div class="px-3 py-2 dropdown-item text-dark" style="cursor: pointer;"
                                onclick="selectBank('{{ $bank['bankId'] }}', '{{ $bank['name'] }}', '{{ $bank['ifscGlobal'] }}')"
                                data-name="{{ $bank['name'] }}">
                                {{ $bank['name'] }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Hidden input for bankId -->
                <input type="hidden" name="bankname" id="bank-hidden">

                <!-- IFSC input (readonly) -->
                <div class="mb-3">
                    <label for="ifsc" class="form-label">IFSC Code</label>
                    <input type="text" name="ifsc" id="ifsc" class="form-control" placeholder="Auto-filled IFSC" readonly>
                </div>

                <!-- Checkbox for verification -->
                <!--<div class="form-check mb-3">-->
                <!--    <input type="checkbox" class="form-check-input" name="verifyCheck">-->
                <!--    <label class="form-check-label" for="verifyCheck">-->
                <!--        I confirm that the bank account details have been verified -->
                <!--    </label>-->
                <!--</div>-->
                <div class="form-check mb-3">
    <input type="checkbox" name="verifyCheck" id="account_verified" class="form-check-input">
    <label for="account_verified" class="form-check-label">
        I confirm that I want to verify my bank account details.
    </label>
    <div class="form-text text-muted">
        (Tick this box only if you want us to verify your bank account. Otherwise, you can proceed without verification.)
    </div>
</div>

                <!-- Hidden Latitude and Longitude -->
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-4">
                        Register Beneficiary
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleBankDropdown() {
        document.getElementById('bank-dropdown').style.display = 'block';
    }

    function filterBanks() {
        const input = document.getElementById('bank-search').value.toLowerCase();
        const items = document.querySelectorAll('#bank-dropdown .dropdown-item');

        items.forEach(item => {
            const name = item.getAttribute('data-name').toLowerCase();
            item.style.display = name.includes(input) ? 'block' : 'none';
        });
    }

    function selectBank(id, name, ifsc) {
        document.getElementById('bank-search').value = name;
        document.getElementById('bank-hidden').value = name;
        document.getElementById('ifsc').value = ifsc;
        document.getElementById('bank-dropdown').style.display = 'none';
    }

    document.addEventListener('click', function (e) {
        const search = document.getElementById('bank-search');
        const dropdown = document.getElementById('bank-dropdown');
        if (!search.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    // Fetch Geolocation
    window.onload = function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            }, function (error) {
                console.error('Error getting location:', error.message);
                alert('Location permission is denied. Please enable location and try again.');
            });
        } else {
            alert('Geolocation is not supported by this browser.');
        }
    };

    // Prevent form submit if checkbox not ticked
    function checkVerification() {
        if (!document.getElementById('verifyCheck').checked) {
            alert("Please verify the account by ticking the checkbox ✅");
            return false;
        }
        return true;
    }
</script>

@endsection
