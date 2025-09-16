@extends('layouts.app')

@section('content')
    <div class="container text-center">
        <h2>Scan this GCash QR to Pay</h2>
        <p><strong>Reference:</strong> {{ $booking->payment->reference_number }}</p>
        <p><strong>Amount:</strong> ₱{{ number_format($booking->payment->amount, 2) }}</p>
        <img src="data:image/png;base64,{{ $qrCode }}" alt="GCash QR Code" class="img-fluid" style="max-width: 300px;">
        <p class="mt-3 text-muted">A copy has also been sent to your email ({{ $booking->user->email }}).</p>
    </div>
@endsection
