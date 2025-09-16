<!DOCTYPE html>
<html>

<head>
    <title>Payment Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .receipt-container {
            max-width: 600px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        .info {
            margin-bottom: 10px;
        }

        .info label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .btn-print {
            display: inline-block;
            margin: 20px auto 0;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="receipt-container">
        <h2>Payment Receipt</h2>

        <div class="info">
            <label>Guest Name:</label> {{ $payment->booking->user->first_name }}
            {{ $payment->booking->user->last_name }}
        </div>

        <div class="info">
            <label>Room Type:</label> {{ $payment->booking->room->roomType->name }}
        </div>

        <div class="info">
            <label>Room No.</label> {{ $payment->booking->room->room_number }}
        </div>

        <div class="info">
            <label>Check-in Date:</label> {{ $payment->booking->check_in_date }}
        </div>

        <div class="info">
            <label>Check-out Date:</label> {{ $payment->booking->check_out_date }}
        </div>

        <div class="info">
            <label>Price per Night:</label> ₱{{ number_format($payment->booking->room->roomType->price_per_night, 2) }}
        </div>

        <div class="info">
            <label>Total Paid:</label> ₱{{ number_format($payment->amount, 2) }}
        </div>

        <div class="info">
            <label>Payment Date:</label> {{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') }}
        </div>

        <div class="info">
            <label>Payment Method:</label> {{ $payment->payment_method }}
        </div>

        <div class="info">
            <label>Remarks:</label> {{ $payment->remarks ?? 'N/A' }}
        </div>

        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn-print">Print Receipt</button>
        </div>
    </div>

</body>

</html>
