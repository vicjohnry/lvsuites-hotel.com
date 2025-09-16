<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>E-wallets</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h1>Hello {{ $booking->user->first_name }},</h1>

    <p>Thank you for booking with us!</p>

    {{-- <p>Send the payment to this number: <strong>09090528444</strong></p>

    <p>
        Since you selected <strong>E-Wallets</strong> as your payment method, please pay the total amount below to
        complete your reservation:
    </p>

    <p><strong>Total Amount: ₱{{ number_format($booking->total_price, 2) }}</strong></p> --}}

    <p><strong>Total Amount: ₱{{ number_format($booking->total_price, 2) }}</strong></p>

    <p>Send payment to <strong>09090528444</strong> via GCash or Maya.</p>

    <p>Or scan the QR code below to view payment instructions:</p>

    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=Send%20₱{{ number_format($booking->total_price, 2, '.', '') }}%20to%2009090528444%20via%20GCash%20or%20Maya"
        alt="E-wallet Payment QR">

    <p>Please pay via GCash, Maya, or other supported e-wallets and send the payment confirmation.</p>

    <p>If you have any questions, feel free to contact us at <a href="mailto:lvsuites@gmail.com">lvsuites@gmail.com</a>.
    </p>

    <p>Thanks,<br>
        LV Suites Team</p>

</body>

</html>
