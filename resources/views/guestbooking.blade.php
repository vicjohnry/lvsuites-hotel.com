<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LVSuites </title>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/datatables@1.12.1/css/jquery.dataTables.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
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

        .user-count {
            font-size: 16px;
            color: black;
            margin-right: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .fc .fc-daygrid-day-number {
            color: #16a34a !important;
        }

        .fc .fc-col-header-cell-cushion {
            color: #16a34a !important;
        }

        .fc-event {
            color: green !important;
            background-color: white !important;
            border-color: green !important;
        }

        /* Pantayin ang taas ng bawat .room gamit Flexbox */
        .our_room .row {
            display: flex;
            flex-wrap: wrap;
        }

        .room {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            padding: 10px;
        }

        /* Pantayin ang taas ng larawan */
        .room_img figure {
            height: 200px;
            /* o depende sa gusto mong taas */
            overflow: hidden;
            margin: 0;
        }

        .room_img figure img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Bed room info na naka-expand para mapuno ang available height */
        .bed_room {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px 0;
        }

        .rtl-row {
            direction: rtl;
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
            {{-- <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title"> --}}
            <h1>Rooms</h1>
            {{-- </div>
                    </div>
                </div>
            </div> --}}
        </div>

        <div class="row">
            @foreach ($rooms as $room)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div id="serv_hover" class="room border rounded shadow-sm overflow-hidden">

                        <div class="room_img">
                            <figure class="mb-0">
                                @if ($room->roomType && $room->roomType->image_path)
                                    <img src="{{ asset($room->roomType->image_path) }}"
                                        alt="{{ $room->roomType->name }}" class="img-fluid"
                                        style="width: 100%; height: 250px; object-fit: cover;"
                                        onerror="this.onerror=null; this.src='{{ asset('images/default-room.jpg') }}';" />
                                @else
                                    <img src="{{ asset('images/default-room.jpg') }}" alt="Default Room Image"
                                        class="img-fluid" style="width: 100%; height: 250px; object-fit: cover;" />
                                @endif
                            </figure>
                        </div>

                        <div class="bed_room p-3">
                            <h4 class="fw-bold">{{ $room->roomType->name ?? 'Room' }}</h4>

                            <p class="mb-1"><strong>Room Number:</strong> {{ $room->room_number ?? 'N/A' }}</p>

                            <p class="mb-1">{{ $room->roomType->description ?? 'No description' }}</p>

                            <p class="mb-1"><strong>Price per Night:</strong>
                                ₱{{ number_format($room->roomType->price_per_night, 2) }}</p>

                            <p class="mb-1"><strong>Capacity:</strong>
                                {{ $room->roomType->capacity }}
                                person{{ $room->roomType->capacity > 1 ? 's' : '' }}</p>

                            <p class="mb-2 fw-semibold text-{{ $room->is_available ? 'success' : 'danger' }}">
                                Status: {{ $room->is_available ? 'Available' : 'Not Available' }}
                            </p>

                            @if ($room->is_available)
                                <a href="#" class="btn btn-primary w-100 open-booking-modal"
                                    data-bs-toggle="modal" data-bs-target="#addBookingModal"
                                    data-room-id="{{ $room->id }}"
                                    data-room-price="{{ $room->roomType->price_per_night }}">
                                    Book Now
                                </a>
                            @else
                                <button class="btn btn-secondary w-100" disabled>
                                    Not Available
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="modal fade" id="addBookingModal" tabindex="-1" aria-labelledby="addBookingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addBookingModalLabel">Book This Room</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            @auth
                                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            @endauth

                            <select id="roomSelectOptions" class="d-none">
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
                                        data-room-number="{{ $room->room_number }}"
                                        {{ $hasActiveBooking ? 'disabled' : '' }}>
                                        {{ $room->room_number }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="hidden" id="roomSelect" name="room_id" required>

                            <div class="mb-3">
                                <label for="roomNumber" class="form-label">Room Number</label>
                                <input type="text" id="roomNumber" class="form-control" readonly value="">
                            </div>

                            <div class="mb-3">
                                <label for="pricePerNight" class="form-label">Price per Night</label>
                                <input type="text" id="pricePerNight" class="form-control" readonly
                                    value="₱0.00">
                            </div>

                            <div class="mb-3">
                                <label for="checkIn" class="form-label">Check-in Date</label>
                                <input type="date" id="checkIn" name="check_in_date" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="checkOut" class="form-label">Check-out Date</label>
                                <input type="date" id="checkOut" name="check_out_date" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="totalPrice" class="form-label">Total Price</label>
                                <input type="text" id="totalPrice" name="total_price" class="form-control"
                                    readonly value="₱0.00">
                            </div>

                            <div class="mb-3">
                                <label for="paymentMethod" class="form-label">Payment Method</label>
                                <select id="paymentMethod" class="form-select" name="payment_method" required>
                                    <option value="" disabled selected>Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="gcash">GCash</option>
                                </select>
                            </div>

                            {{-- <div id="gcashRefContainer" class="mb-3 d-none">
                                <label for="gcashReference" class="form-label">GCash Reference No.</label>
                                <input type="text" id="gcashReference" name="gcash_reference"
                                    class="form-control">
                            </div> --}}

                            <input type="hidden" name="remarks" id="remarksInput">

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Confirm Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const bookingButtons = document.querySelectorAll('.open-booking-modal');
                const roomSelectHidden = document.getElementById('roomSelect');
                const roomNumberInput = document.getElementById('roomNumber');
                const pricePerNightInput = document.getElementById('pricePerNight');
                const checkInInput = document.getElementById('checkIn');
                const checkOutInput = document.getElementById('checkOut');
                const totalPriceInput = document.getElementById('totalPrice');

                const roomOptions = document.getElementById('roomSelectOptions').options;

                function updateRoomInfo(roomId) {
                    for (const option of roomOptions) {
                        if (option.value === roomId) {
                            const price = parseFloat(option.getAttribute('data-price')) || 0;
                            const roomNumber = option.getAttribute('data-room-number') || '';

                            roomNumberInput.value = roomNumber;
                            pricePerNightInput.value = `₱${price.toFixed(2)}`;

                            return price;
                        }
                    }

                    roomNumberInput.value = '';
                    pricePerNightInput.value = '₱0.00';
                    return 0;
                }

                function calculateTotalPrice(pricePerNight) {
                    const checkInDate = new Date(checkInInput.value);
                    const checkOutDate = new Date(checkOutInput.value);

                    if (!isNaN(checkInDate) && !isNaN(checkOutDate) && checkOutDate > checkInDate) {
                        const nights = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                        const total = pricePerNight * nights;
                        totalPriceInput.value = `₱${total.toFixed(2)}`;
                    } else {
                        totalPriceInput.value = '₱0.00';
                    }
                }

                bookingButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const roomId = this.getAttribute('data-room-id');

                        roomSelectHidden.value = roomId;

                        checkInInput.value = '';
                        checkOutInput.value = '';
                        totalPriceInput.value = '₱0.00';

                        const price = updateRoomInfo(roomId);

                        function onDateChange() {
                            calculateTotalPrice(price);
                        }

                        checkInInput.removeEventListener('change', onDateChange);
                        checkOutInput.removeEventListener('change', onDateChange);

                        checkInInput.addEventListener('change', onDateChange);
                        checkOutInput.addEventListener('change', onDateChange);
                    });
                });

                const paymentMethodSelect = document.querySelector('select[name="payment_method"]');
                const gcashRefContainer = document.getElementById('gcashRefContainer');

                paymentMethodSelect.addEventListener('change', function() {
                    if (this.value === 'gcash') {
                        gcashRefContainer.classList.remove('d-none');
                    } else {
                        gcashRefContainer.classList.add('d-none');
                        const gcashInput = gcashRefContainer.querySelector('input[name="gcash_reference"]');
                        if (gcashInput) gcashInput.value = '';
                    }
                });
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const bookingButtons = document.querySelectorAll('.open-booking-modal');
                const roomSelect = document.getElementById('roomSelect');
                const pricePerNightInput = document.getElementById(
                    'pricePerNight');
                const totalPriceInput = document.getElementById('totalPrice');
                const checkInInput = document.getElementById('checkIn');
                const checkOutInput = document.getElementById('checkOut');

                bookingButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const roomId = this.getAttribute('data-room-id');

                        for (const option of roomSelect.options) {
                            option.selected = (option.value === roomId);
                        }

                        checkInInput.value = '';
                        checkOutInput.value = '';
                        totalPriceInput.value = '₱0.00';

                        updatePricePerNight();
                    });
                });

                function updatePricePerNight() {
                    const selectedOption = roomSelect.options[roomSelect.selectedIndex];
                    const price = parseFloat(selectedOption?.getAttribute('data-price')) || 0;
                    pricePerNightInput.value = `₱${price.toFixed(2)}`;
                }

                function calculateTotalPrice() {
                    const selectedOption = roomSelect.options[roomSelect.selectedIndex];
                    const pricePerNight = parseFloat(selectedOption?.getAttribute('data-price')) || 0;

                    const checkInDate = new Date(checkInInput.value);
                    const checkOutDate = new Date(checkOutInput.value);

                    if (!isNaN(checkInDate) && !isNaN(checkOutDate) && checkOutDate > checkInDate) {
                        const nights = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                        const total = pricePerNight * nights;
                        totalPriceInput.value = `₱${total.toFixed(2)}`;
                    } else {
                        totalPriceInput.value = '₱0.00';
                    }
                }

                roomSelect.addEventListener('change', () => {
                    updatePricePerNight();
                    calculateTotalPrice();
                });

                checkInInput.addEventListener('change', calculateTotalPrice);
                checkOutInput.addEventListener('change', calculateTotalPrice);

                const paymentMethodSelect = document.querySelector('select[name="payment_method"]');
                const gcashRefContainer = document.getElementById('gcashRefContainer');

                paymentMethodSelect.addEventListener('change', function() {
                    if (this.value === 'gcash') {
                        gcashRefContainer.classList.remove('d-none');
                    } else {
                        gcashRefContainer.classList.add('d-none');
                        const gcashInput = gcashRefContainer.querySelector('input[name="gcash_reference"]');
                        if (gcashInput) gcashInput.value = '';
                    }
                });

                if (roomSelect.value) {
                    updatePricePerNight();
                }
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.12.1/js/dataTables.bootstrap5.min.js"></script>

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
</body>

</html>
