<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> LVSuites </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.12.1/css/dataTables.bootstrap5.min.css"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .header {
            background: linear-gradient(135deg, #f08103, #ffa836);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0, 255, 0, 0.5);
        }

        .sidebar {
            background-color: #f3bb53;
            color: #000;
            height: 100vh;
            position: fixed;
            top: 60px;
            left: 0;
            width: 250px;
            padding-top: 20px;
            overflow-y: auto;
        }

        .sidebar a {
            color: #000;
            display: block;
            padding: 10px 15px;
            text-decoration: none;
        }

        .sidebar a:hover {
            color: #fff;
            background-color: #495057;
        }

        .sidebar a.active,
        .sidebar .list-group-item.active {
            background-color: #495057;
            color: #fff;
            font-weight: bold;
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
            margin-top: 60px;
        }

        .table th {
            background-color: grey;
            color: #fff;
            text-align: center;
        }

        .table tbody tr:hover {
            background-color: #f4f9fc;
        }

        .dropdown-menu a {
            color: black;
        }

        .btn-custom {
            margin-top: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .d-flex {
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }

        .btn-custom {
            margin-left: 10px;
        }

        .btn-custom {
            background-color: grey;
            border-color: black;
        }

        .btn-custom:hover {
            background-color: #fdbd34;
            border-color: black;
        }

        .btn-custom:focus,
        .btn-custom:active {
            box-shadow: none;
            outline: none;
        }

        .alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: 90%;
            max-width: 400px;
            display: none;
        }
    </style>
</head>

<body>

    <div class="header d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="40">
            <span class="ms-2" style="font-size: 18px; font-weight: bold; color: #343a40;">Lvsuites Hotel Management
                System with Automated Door Locked Using RFID</span>
        </div>

        <div class="d-flex align-items-center">
            <span id="dateTime" class="me-3" style="font-size: 14px; color: #343a40;"></span>

            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle d-flex align-items-center" type="button"
                    id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    @if (Auth::user()->profilePicture && Auth::user()->profilePicture->file_path)
                        <img src="{{ asset('storage/' . Auth::user()->profilePicture->file_path) }}"
                            class="rounded-circle" width="30" height="30"
                            style="object-fit: cover; margin-right: 8px;" id="dropdownAvatar">
                    @else
                        <img src="{{ asset('images/default-avatar.jpg') }}" class="rounded-circle" width="30"
                            height="30" style="object-fit: cover; margin-right: 8px;" id="dropdownAvatar">
                    @endif

                    Hello! {{ Auth::user()->first_name ?? 'Guest' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>

    </div>

    <script>
        function updateDateTime() {
            const now = new Date();
            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            const dateTimeString = now.toLocaleString('en-US', options);
            document.getElementById('dateTime').textContent = dateTimeString;
        }

        setInterval(updateDateTime, 1000);

        updateDateTime();
    </script>

    <div class="sidebar">
        <ul class="list-unstyled">

            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('account') ? 'active' : '' }}"
                    href="{{ route('account') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            @if (auth()->user()->role && !in_array(auth()->user()->role->role_name, ['guest']))
                {{-- <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('hotels') ? 'active' : '' }}"
                        href="{{ route('hotels') }}">
                        <i class="fas fa-hotel"></i> Hotel
                    </a>
                </li> --}}

                @php
                    $reportActive =
                        request()->routeIs('room') || request()->routeIs('rooms.*') || request()->routeIs('roomtype');
                @endphp

                <li class="nav-item">
                    <a class="d-block py-2 px-3 {{ $reportActive ? 'active' : '' }}" href="#collapseReports"
                        data-bs-toggle="collapse" role="button" aria-expanded="{{ $reportActive ? 'true' : 'false' }}"
                        aria-controls="collapseReports">
                        <i class="fas fa-bed"></i> Rooms
                    </a>

                    <div id="collapseReports" class="collapse {{ $reportActive ? 'show' : '' }}">
                        <div class="list-group">
                            <a class="list-group-item list-group-item-action {{ request()->routeIs('room') || request()->routeIs('rooms.*') ? 'active' : '' }}"
                                href="{{ route('room') }}">
                                <i class="fas fa-chalkboard-teacher me-2" style="font-size: 18px;"></i> Manage Rooms
                            </a>

                            <a class="list-group-item list-group-item-action {{ request()->routeIs('roomtype') ? 'active' : '' }}"
                                href="{{ route('roomtype') }}">
                                <i class="fas fa-th-large me-2"></i> Room Types
                            </a>
                        </div>
                    </div>
                </li>

                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('booking') ? 'active' : '' }}"
                        href="{{ route('booking') }}">
                        <i class="fas fa-calendar-alt"></i> Bookings
                    </a>
                </li>

                {{-- <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('user.profile') ? 'active' : '' }}"
                        href="{{ route('user.profile') }}">
                        <i class="fas fa-users"></i> Guest
                    </a>
                </li> --}}

                @php
                    $userActive = request()->routeIs('user.guest') || request()->routeIs('user.staff');
                @endphp

                <li class="nav-item">
                    <a class="d-block py-2 px-3 {{ $userActive ? 'active' : '' }}" href="#collapseUsers"
                        data-bs-toggle="collapse" role="button" aria-expanded="{{ $userActive ? 'true' : 'false' }}"
                        aria-controls="collapseUsers">
                        <i class="fas fa-users"></i> Users
                    </a>

                    <div id="collapseUsers" class="collapse {{ $userActive ? 'show' : '' }}">
                        <div class="list-group">
                            <a class="list-group-item list-group-item-action {{ request()->routeIs('user.profile') ? 'active' : '' }}"
                                href="{{ route('user.profile') }}">
                                <i class="fas fa-user me-2"></i> Guest
                            </a>
                            @if (auth()->user()->role && !in_array(auth()->user()->role->role_name, ['staff']))
                                <a class="list-group-item list-group-item-action {{ request()->routeIs('user.staff') ? 'active' : '' }}"
                                    href="{{ route('user.staff') }}">
                                    <i class="fas fa-user-tie me-2"></i> Staff
                                </a>
                            @endif
                        </div>
                    </div>
                </li>

                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('payments.*') ? 'active' : '' }}"
                        href="{{ route('payments.index') }}">
                        <i class="fas fa-credit-card"></i> Payment
                    </a>
                </li>

                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                        href="{{ route('reports.index') }}">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                </li>

                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('doorlogs') ? 'active' : '' }}"
                        href="{{ route('doorlogs') }}">
                        <i class="fas fa-door-open"></i> Door Logs
                    </a>
                </li>

            @endif

            @if (auth()->user()->role && in_array(auth()->user()->role->role_name, ['guest']))
                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('guest.booking') ? 'active' : '' }}"
                        href="{{ route('guest.booking') }}">
                        <i class="fas fa-book"></i> All Rooms
                    </a>
                </li>

                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('mybooking') ? 'active' : '' }}"
                        href="{{ route('mybooking') }}">
                        <i class="fas fa-calendar-check"></i> My Booking
                    </a>
                </li>

                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('my.payment') ? 'active' : '' }}"
                        href="{{ route('my.payment') }}">
                        <i class="fas fa-wallet"></i> My Payment
                    </a>
                </li>
            @endif

            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('messages.*') ? 'active' : '' }}"
                    href="{{ route('messages.index') }}">
                    <i class="fas fa-envelope"></i> Messages
                </a>
            </li>

        </ul>
    </div>

    <div class="main-content">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successMessage">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center">
            <h1>Booking Management</h1>

            <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                <i class="bi bi-file-earmark-plus"></i> Add Booking
            </button>

        </div>

        <div class="table-responsive">
            <table id="bookingsTable" class="table table-striped table-bordered mt-3">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>User</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Time Remaining</th>
                        <th>Total Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->user->first_name ?? 'N/A' }}</td>
                            <td>{{ $booking->room->room_number ?? 'N/A' }}</td>
                            <td>{{ $booking->check_in_date }}</td>
                            <td>{{ $booking->check_out_date }}</td>
                            <td>
                                @php
                                    $checkOut = \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d H:i:s');
                                @endphp
                                <span class="countdown-timer" data-checkout="{{ $checkOut }}"></span>
                            </td>
                            <td>{{ number_format($booking->total_price, 2) }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#editBookingModal{{ $booking->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>

                                @if (auth()->user()->role && auth()->user()->role->role_name === 'admin')
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteBookingModal{{ $booking->id }}" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                @endif

                            </td>
                        </tr>

                        <div class="modal fade" id="editBookingModal{{ $booking->id }}" tabindex="-1"
                            aria-labelledby="editBookingModalLabel{{ $booking->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editBookingModalLabel{{ $booking->id }}">
                                                Edit Booking</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label for="user_display_{{ $booking->id }}"
                                                    class="form-label">User</label>
                                                <input type="text" class="form-control"
                                                    id="user_display_{{ $booking->id }}"
                                                    value="{{ $booking->user->first_name }}" readonly>
                                            </div>

                                            <div class="mb-3">
                                                <label for="roomSelect{{ $booking->id }}" class="form-label">Room
                                                    Number</label>
                                                <select id="roomSelect{{ $booking->id }}" name="room_id"
                                                    class="form-select" required>
                                                    <option value="" disabled>Select Room</option>
                                                    @foreach ($rooms as $room)
                                                        @php
                                                            $today = \Carbon\Carbon::today();
                                                            $hasActiveBooking = $room->bookings
                                                                ->where('id', '!=', $booking->id)
                                                                ->where('check_in_date', '<=', $today)
                                                                ->where('check_out_date', '>=', $today)
                                                                ->isNotEmpty();
                                                        @endphp
                                                        <option value="{{ $room->id }}"
                                                            data-price="{{ $room->roomType->price_per_night }}"
                                                            {{ $room->id == $booking->room_id ? 'selected' : '' }}
                                                            {{ $hasActiveBooking ? 'disabled' : '' }}>
                                                            {{ $room->room_number }} -
                                                            ₱{{ number_format($room->roomType->price_per_night, 2) }}
                                                            {{ $hasActiveBooking ? '(Not Available)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="checkIn{{ $booking->id }}" class="form-label">Check-in
                                                    Date</label>
                                                <input type="date" id="checkIn{{ $booking->id }}"
                                                    name="check_in_date" class="form-control"
                                                    value="{{ $booking->check_in_date }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="checkOut{{ $booking->id }}" class="form-label">Check-out
                                                    Date</label>
                                                <input type="date" id="checkOut{{ $booking->id }}"
                                                    name="check_out_date" class="form-control"
                                                    value="{{ $booking->check_out_date }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="totalPrice{{ $booking->id }}" class="form-label">Total
                                                    Price</label>
                                                <input type="text" id="totalPrice{{ $booking->id }}"
                                                    name="total_price" class="form-control" readonly
                                                    value="₱{{ number_format($booking->total_price, 2) }}">
                                            </div>

                                            <div class="mb-3">
                                                <label for="payment_method_{{ $booking->id }}"
                                                    class="form-label">Payment Method</label>
                                                <select class="form-select" name="payment_method"
                                                    id="payment_method_{{ $booking->id }}" required>
                                                    <option value="" disabled>Select Payment Method</option>
                                                    <option value="cash"
                                                        {{ $booking->payment_method === 'cash' ? 'selected' : '' }}>
                                                        Cash</option>
                                                    <option value="gcash"
                                                        {{ $booking->payment_method === 'gcash' ? 'selected' : '' }}>
                                                        GCash</option>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-secondary">Update Booking</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="deleteBookingModal{{ $booking->id }}" tabindex="-1"
                            aria-labelledby="deleteBookingLabel{{ $booking->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="deleteBookingLabel{{ $booking->id }}">Delete
                                                Booking</h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete this booking for
                                            <strong>{{ $booking->user->first_name ?? 'N/A' }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="addBookingModal" tabindex="-1" aria-labelledby="addBookingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addBookingModalLabel">Add New Booking</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label for="user_id" class="form-label">User</label>
                                <select id="user_id" class="form-select" name="user_id" required>
                                    <option value="" disabled selected>Select User</option>
                                    @foreach ($users as $user)
                                        @if ($user->role && $user->role->role_name === 'guest')
                                            <option value="{{ $user->id }}">{{ $user->first_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="room_id" class="form-label">Room Number</label>
                                <select id="roomSelect" name="room_id" class="form-select" required>
                                    <option value="" disabled selected>Select Room</option>
                                    @foreach ($rooms as $room)
                                        @php
                                            $today = \Carbon\Carbon::today();
                                            $hasActiveBooking = $room->bookings
                                                ->where('check_in_date', '<=', $today)
                                                ->where('check_out_date', '>=', $today)
                                                ->isNotEmpty();
                                        @endphp
                                        <option value="{{ $room->id }}"
                                            data-price="{{ $room->roomType->price_per_night }}"
                                            {{ $hasActiveBooking ? 'disabled' : '' }}>
                                            {{ $room->room_number }} -
                                            ₱{{ number_format($room->roomType->price_per_night, 2) }}
                                            {{ $hasActiveBooking ? '(Not Available)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="check_in_date" class="form-label">Check-in Date</label>
                                <input type="date" id="checkIn" name="check_in_date" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="check_out_date" class="form-label">Check-out Date</label>
                                <input type="date" id="checkOut" name="check_out_date" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="total_price" class="form-label">Total Price</label>
                                <input type="text" id="totalPrice" class="form-control" name="total_price"
                                    readonly value="₱0.00">
                            </div>

                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select id="payment_method" class="form-select" name="payment_method" required>
                                    <option value="" disabled selected>Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="gcash">GCash</option>
                                </select>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-secondary">Add Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>

    <script>
        function updateCountdowns() {
            const timers = document.querySelectorAll('.countdown-timer');

            timers.forEach(timer => {
                const checkoutTime = new Date(timer.getAttribute('data-checkout')).getTime();
                const now = new Date().getTime();
                const distance = checkoutTime - now;

                if (distance <= 0) {
                    timer.innerHTML = '<span class="text-danger">Expired</span>';
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                timer.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
            });
        }

        setInterval(updateCountdowns, 1000);
        updateCountdowns();
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("bookingForm");
            const paymentSelect = form?.querySelector('select[name="payment_method"]');
            const roomSelect = document.getElementById('roomSelect');
            const checkIn = document.getElementById('checkIn');
            const checkOut = document.getElementById('checkOut');
            const totalPriceInput = document.getElementById('totalPrice');
            const gcashRefContainer = document.getElementById('gcashRefContainer');
            const remarksInput = document.getElementById('remarksInput');

            function calculateTotalPrice() {
                const selectedOption = roomSelect.options[roomSelect.selectedIndex];
                const pricePerNight = parseFloat(selectedOption?.dataset.price) || 0;

                const checkInDate = new Date(checkIn.value);
                const checkOutDate = new Date(checkOut.value);

                if (checkIn.value && checkOut.value && checkOutDate > checkInDate) {
                    const diffTime = Math.abs(checkOutDate - checkInDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    const total = diffDays * pricePerNight;
                    totalPriceInput.value = `₱${total.toFixed(2)}`;
                } else {
                    totalPriceInput.value = '₱0.00';
                }
            }

            if (paymentSelect) {
                paymentSelect.addEventListener('change', function() {
                    if (this.value === 'gcash') {
                        gcashRefContainer?.classList.remove('d-none');
                    } else {
                        gcashRefContainer?.classList.add('d-none');
                    }
                });
            }

            roomSelect?.addEventListener('change', calculateTotalPrice);
            checkIn?.addEventListener('change', calculateTotalPrice);
            checkOut?.addEventListener('change', calculateTotalPrice);

            form?.addEventListener("submit", function() {
                if (remarksInput) {
                    remarksInput.value = paymentSelect?.value === 'gcash' ? 'Paid via GCash' :
                        'Paid with cash';
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach ($bookings as $booking)
                const roomSelect{{ $booking->id }} = document.getElementById('roomSelect{{ $booking->id }}');
                const checkIn{{ $booking->id }} = document.getElementById('checkIn{{ $booking->id }}');
                const checkOut{{ $booking->id }} = document.getElementById('checkOut{{ $booking->id }}');
                const totalPriceInput{{ $booking->id }} = document.getElementById(
                    'totalPrice{{ $booking->id }}');
                const paymentSelect{{ $booking->id }} = document.getElementById(
                    'payment_method_{{ $booking->id }}');
                const gcashRefContainer{{ $booking->id }} = document.getElementById(
                    'gcashRefContainer{{ $booking->id }}');

                function calculateTotalPrice{{ $booking->id }}() {
                    const selectedOption = roomSelect{{ $booking->id }}.options[roomSelect{{ $booking->id }}
                        .selectedIndex];
                    const pricePerNight = parseFloat(selectedOption?.dataset.price) || 0;

                    const checkInDate = new Date(checkIn{{ $booking->id }}.value);
                    const checkOutDate = new Date(checkOut{{ $booking->id }}.value);

                    if (checkIn{{ $booking->id }}.value && checkOut{{ $booking->id }}.value && checkOutDate >
                        checkInDate) {
                        const diffTime = Math.abs(checkOutDate - checkInDate);
                        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                        const total = diffDays * pricePerNight;

                        totalPriceInput{{ $booking->id }}.value = `₱${total.toFixed(2)}`;
                    } else {
                        totalPriceInput{{ $booking->id }}.value = '₱0.00';
                    }
                }

                paymentSelect{{ $booking->id }}.addEventListener('change', function() {
                    if (this.value === 'gcash') {
                        gcashRefContainer{{ $booking->id }}.classList.remove('d-none');
                    } else {
                        gcashRefContainer{{ $booking->id }}.classList.add('d-none');
                    }
                });

                roomSelect{{ $booking->id }}.addEventListener('change',
                    calculateTotalPrice{{ $booking->id }});
                checkIn{{ $booking->id }}.addEventListener('change', calculateTotalPrice{{ $booking->id }});
                checkOut{{ $booking->id }}.addEventListener('change', calculateTotalPrice{{ $booking->id }});
            @endforeach
        });
    </script>

    <script>
        var tooltipTriggerList = Array.from(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.12.1/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#bookingsTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            if ($('#successMessage').length) {
                $('#successMessage').fadeIn(500);

                setTimeout(function() {
                    $('#successMessage').fadeOut(500);
                }, 5000);
            }
        });
    </script>

    <script>
        const addRoomModal = document.getElementById('addRoomModal');
        addRoomModal.addEventListener('hidden.bs.modal', function() {
            addRoomModal.querySelector('form').reset();
        });
    </script>

</body>

</html>
