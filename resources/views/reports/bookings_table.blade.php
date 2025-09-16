<table class="table table-bordered table-striped">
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
