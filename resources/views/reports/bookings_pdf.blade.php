<!DOCTYPE html>
<html>

<head>
    <title>Booking Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>Booking Report</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>User</th>
                <th>Room</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Total Price</th>
                {{-- <th>Payment Status</th> --}}
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->user->first_name ?? 'N/A' }} {{ $booking->user->last_name ?? 'N/A' }}</td>
                    <td>{{ $booking->room->room_number ?? 'N/A' }}</td>
                    <td>{{ $booking->check_in_date }}</td>
                    <td>{{ $booking->check_out_date }}</td>
                    <td>{{ number_format($booking->total_price, 2) }}</td>
                    {{-- <td>{{ $booking->payment_status }}</td> --}}
                    <td>{{ $booking->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
