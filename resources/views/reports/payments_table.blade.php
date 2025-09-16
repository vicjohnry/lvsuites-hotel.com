<table class="table table-bordered table-striped">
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
