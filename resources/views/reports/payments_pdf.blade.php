<!DOCTYPE html>
<html>

<head>
    <title>Payment Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h2>Payment Report</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>User</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Payment Date</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ optional($payment->booking->user)->first_name }}
                        {{ optional($payment->booking->user)->last_name }}</td>
                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                    <td>{{ $payment->remarks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
