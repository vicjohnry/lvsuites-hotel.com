<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>GCash Payment</title>
</head>

<body>
    <h2>Hi {{ $booking->user->first_name }},</h2>

    <p>Thank you for your booking!</p>
    <p>Please complete your payment via GCash by clicking the button below:</p>

    <p><a href="{{ $checkoutUrl }}"
            style="background-color: #00C853; color: white; padding: 10px 20px; text-decoration: none;">Pay with
            GCash</a></p>

    <p>If the button doesn't work, copy and paste this link into your browser:</p>
    <p>{{ $checkoutUrl }}</p>

    <p>Thanks,<br>The Hotel Team</p>
</body>

</html>
