<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Room;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('report');
    }

    public function loadBookings()
    {
        $bookings = \App\Models\Booking::with(['user', 'room'])->get();
        return view('reports.bookings_table', compact('bookings'));
    }

    public function loadUsers()
    {
        $users = User::whereHas('role', function ($query) {
            $query->where('role_name', 'guest');
        })->get();

        return view('reports.users_table', compact('users'));
    }

    public function loadPayments()
    {
        $payments = Payment::with(['booking.user'])->get();

        return view('reports.payments_table', compact('payments'));
    }

    public function loadRooms()
    {
        // $rooms = \App\Models\Room::withCount(['bookings' => function ($query) {
        //     $query->where('status', 'confirmed'); // or any booking status you want
        // }])->with('roomType')->get();

        $today = Carbon::today();

        $rooms = Room::with(['roomType', 'bookings' => function ($query) use ($today) {
            $query->where('check_in_date', '<=', $today)
                ->where('check_out_date', '>=', $today);
        }])->get();

        return view('reports.rooms_table', compact('rooms'));
    }


    public function export(Request $request)
    {
        $type = $request->query('type');
        $format = $request->query('format');

        if ($type === 'bookings') {
            $bookings = Booking::with(['user', 'room'])->get();

            if ($format === 'pdf') {
                $pdf = Pdf::loadView('reports.bookings_pdf', compact('bookings'));
                return $pdf->download('booking_report.pdf');
            } elseif ($format === 'csv') {
                $csvData = [];
                $csvData[] = ['No.', 'User', 'Room', 'Check In', 'Check Out', 'Total Price', 'Payment Status', 'Created At'];

                $counter = 1;

                foreach ($bookings as $booking) {
                    $csvData[] = [
                        $counter,
                        optional($booking->user)->first_name . ' ' . optional($booking->user)->last_name,
                        optional($booking->room)->room_number ?? 'N/A',
                        $booking->check_in_date,
                        $booking->check_out_date,
                        $booking->total_price,
                        $booking->payment_status,
                        $booking->created_at->format('Y-m-d H:i:s'),
                    ];
                    $counter++;
                }

                $filename = 'booking_report.csv';
                $handle = fopen('php://memory', 'w');
                foreach ($csvData as $row) {
                    fputcsv($handle, $row);
                }
                rewind($handle);

                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => "attachment; filename=\"$filename\"",
                ];

                return Response::stream(function () use ($handle) {
                    fpassthru($handle);
                }, 200, $headers);
            }
        } elseif ($type === 'payment') {
            $payments = Payment::with(['booking.user'])->get();

            if ($format === 'pdf') {
                $pdf = Pdf::loadView('reports.payments_pdf', compact('payments'));
                return $pdf->download('payments_report.pdf');
            } elseif ($format === 'csv') {
                $filename = 'payments_report.csv';
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => "attachment; filename=\"$filename\"",
                ];

                $callback = function () use ($payments) {
                    $handle = fopen('php://output', 'w');
                    fputcsv($handle, ['No.', 'User', 'Amount', 'Method', 'Payment Date', 'Remarks']);

                    $counter = 1;

                    foreach ($payments as $payment) {
                        $user = optional($payment->booking->user);
                        fputcsv($handle, [

                            $counter,
                            // optional($payment->booking)->id,
                            $user ? $user->first_name . ' ' . $user->last_name : 'N/A',
                            $payment->amount,
                            $payment->payment_method,
                            $payment->payment_date,
                            $payment->remarks,
                        ]);
                        $counter++;
                    }

                    fclose($handle);
                };

                return Response::stream($callback, 200, $headers);
            }
        } elseif ($type === 'guests') {
            $guests = User::whereHas('role', function ($query) {
                $query->where('role_name', 'guest');
            })->get();

            if ($format === 'pdf') {
                $pdf = PDF::loadView('reports.users_pdf', compact('guests'));
                return $pdf->download('guests_report.pdf');
            } elseif ($format === 'csv') {
                $filename = 'guests_report.csv';
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => "attachment; filename=\"$filename\"",
                ];

                $callback = function () use ($guests) {
                    $handle = fopen('php://output', 'w');
                    fputcsv($handle, ['No.', 'First Name', 'Last Name', 'Email', 'Created At']);

                    $counter = 1;

                    foreach ($guests as $guest) {
                        fputcsv($handle, [

                            $counter,
                            $guest->first_name,
                            $guest->last_name,
                            $guest->email,
                            $guest->created_at->format('Y-m-d H:i:s'),
                        ]);
                        $counter++;
                    }

                    fclose($handle);
                };

                return response()->stream($callback, 200, $headers);
            }
        } elseif ($type === 'rooms') {
            $rooms = Room::withCount(['bookings' => function ($query) {
                $query->where('status', 'confirmed');
            }])->with('roomType')->get();

            if ($format === 'pdf') {
                $pdf = PDF::loadView('reports.rooms_pdf', compact('rooms'));
                return $pdf->download('room_utilization_report.pdf');
            } elseif ($format === 'csv') {
                $filename = 'room_utilization.csv';
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => "attachment; filename=\"$filename\"",
                ];

                $callback = function () use ($rooms) {
                    $handle = fopen('php://output', 'w');

                    fputcsv($handle, ['No.', 'Room Number', 'Room Type', 'Status']);

                    $counter = 1;

                    foreach ($rooms as $room) {
                        $status = $room->bookings->isNotEmpty() ? 'Booked' : 'Available';

                        fputcsv($handle, [
                            $counter,
                            $room->room_number,
                            optional($room->roomType)->name ?? 'N/A',
                            $status
                        ]);

                        $counter++;
                    }

                    fclose($handle);
                };


                return Response::stream($callback, 200, $headers);
            }
        } else {
            abort(404);
        }
    }
}
