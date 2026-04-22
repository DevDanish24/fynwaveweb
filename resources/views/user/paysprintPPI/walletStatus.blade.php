@extends('user/include.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Wallet Load Status --}}
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Wallet Load Status</h4>
                    <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">← Back</a>
                </div>
                <div class="card-body p-4">

                    {{-- Wallet Load Form --}}
                    <form action="{{ route('wallet-load.check') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Reference ID</label>
                                <input type="text"
                                       name="refid"
                                       class="form-control"
                                       value="{{ old('refid', $refId ?? request('refid') ?? 'N/A') }}"
                                       readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Merchant Code</label>
                                <input type="text"
                                       name="merchant_code"
                                       class="form-control"
                                       value="{{ session('username') }}"
                                       required>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    🔍 Check Wallet Status
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Wallet Result --}}
                    @isset($result)
                        @if(session('active_tab') === 'wallet-load')
                            @php
                                $status  = $result['status'] ?? false;
                                $message = $result['message'] ?? 'No message';
                                $data    = $result['data'] ?? [];
                                $fields  = [
                                    'refid'        => 'Reference ID',
                                    'amount'       => 'Amount',
                                    'status'       => 'Wallet Status',
                                    'remarks'      => 'Remarks',
                                    'daterefunded' => 'Date Refunded',
                                ];
                            @endphp

                            {{-- Status Alert --}}
                            <div class="alert {{ $status === true ? 'alert-success' : 'alert-danger' }} text-center">
                                <strong>{{ $message }}</strong>
                            </div>

                            {{-- Details Table --}}
                            @if(!empty($data))
                                <table class="table table-bordered table-striped mt-3">
                                    <tbody>
                                        @foreach($fields as $key => $label)
                                            <tr>
                                                <th>{{ $label }}</th>
                                                <td>{{ $data[$key] ?? 'null' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        @endif
                    @endisset

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
