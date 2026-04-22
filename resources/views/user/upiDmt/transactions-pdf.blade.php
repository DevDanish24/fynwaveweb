{{-- resources/views/user/upiDmt/exports/transactions-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>UPI Transactions</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width:100%; border-collapse: collapse;}
        th,td { border:1px solid #ddd; padding:6px; }
        th { background:#f5f5f5; }
        h3 { margin-bottom:8px; }
    </style>
</head>
<body>
    <h3>UPI Transactions</h3>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Txn ID</th><th>Order ID</th><th>Amount</th><th>UPI ID</th><th>Name</th><th>Status</th><th>Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $i => $r)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $r->txnid }}</td>
                    <td>{{ $r->orderId }}</td>
                    <td>{{ number_format((float)$r->amount,2) }}</td>
                    <td>{{ $r->upiId }}</td>
                    <td>{{ $r->name }}</td>
                    <td>{{ ucfirst($r->status) }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->created_at)->format('Y-m-d H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
