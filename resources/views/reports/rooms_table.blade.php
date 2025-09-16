<table class="table table-bordered table-striped">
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
