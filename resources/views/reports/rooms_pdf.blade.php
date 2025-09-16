<!DOCTYPE html>
<html>

<head>
    <title>Room Utilization Report</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h2>Room Utilization Report</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Room Number</th>
                <th>Room Type</th>
                <th>Status</th>
                {{-- <th>Total Confirmed Bookings</th> --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($rooms as $room)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ optional($room->roomType)->name ?? 'N/A' }}</td>
                    <td>
                        @if ($room->bookings->isNotEmpty())
                            <span class="badge bg-danger">Booked</span>
                        @else
                            <span class="badge bg-success">Available</span>
                        @endif
                    </td>
                    {{-- <td>{{ $room->bookings_count }}</td> --}}
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
