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
            background-color: #026e38;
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
            background-color: #026e38;
            border-color: #026e38;
        }

        .btn-custom:hover {
            background-color: #025b2b;
            border-color: #025b2b;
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
                <li>
                    <a class="d-block py-2 px-3 {{ request()->routeIs('hotels') ? 'active' : '' }}"
                        href="{{ route('hotels') }}">
                        <i class="fas fa-hotel"></i> Hotel
                    </a>
                </li>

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

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successMessage">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center">
            <h1>Hotel</h1>

            <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addHotelModal">
                <i class="bi bi-file-earmark-plus"></i> Add Hotel
            </button>

        </div>

        {{-- Hotels Table --}}
        <div class="table-responsive">
            <table id="hotelsTable" class="table table-striped table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Hotel Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Stars</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hotels as $hotel)
                        <tr>
                            <td>{{ $hotel->user->first_name ?? 'N/A' }}</td>
                            <td>{{ $hotel->name }}</td>
                            <td>{{ $hotel->address }}</td>
                            <td>{{ $hotel->phone }}</td>
                            <td>{{ $hotel->email }}</td>
                            <td>{{ $hotel->stars }}</td>
                            <td>{{ \Carbon\Carbon::parse($hotel->check_in_time)->format('h:i A') }}</td>
                            <td>{{ \Carbon\Carbon::parse($hotel->check_out_time)->format('h:i A') }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#editHotelModal{{ $hotel->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $hotel->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>


                        </tr>
                        <div class="modal fade" id="editHotelModal{{ $hotel->id }}" tabindex="-1"
                            aria-labelledby="editHotelModalLabel{{ $hotel->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editHotelModalLabel{{ $hotel->id }}">Edit
                                            Hotel</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                                        <form action="{{ route('hotels.update', $hotel->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="user_id{{ $hotel->id }}"
                                                        class="form-label">Staff</label>
                                                    <select name="user_id" id="user_id{{ $hotel->id }}"
                                                        class="form-select" required>
                                                        <option value="">Select Staff</option>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}"
                                                                {{ $hotel->user_id == $user->id ? 'selected' : '' }}>
                                                                {{ $user->first_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="name{{ $hotel->id }}" class="form-label">Hotel
                                                        Name</label>
                                                    <input type="text" name="name"
                                                        id="name{{ $hotel->id }}" class="form-control"
                                                        value="{{ old('name', $hotel->name) }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="address{{ $hotel->id }}"
                                                        class="form-label">Address</label>
                                                    <input type="text" name="address"
                                                        id="address{{ $hotel->id }}" class="form-control"
                                                        value="{{ old('address', $hotel->address) }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="phone{{ $hotel->id }}"
                                                        class="form-label">Phone</label>
                                                    <input type="text" name="phone"
                                                        id="phone{{ $hotel->id }}" class="form-control"
                                                        value="{{ old('phone', $hotel->phone) }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="email{{ $hotel->id }}"
                                                        class="form-label">Email</label>
                                                    <input type="email" name="email"
                                                        id="email{{ $hotel->id }}" class="form-control"
                                                        value="{{ old('email', $hotel->email) }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="stars{{ $hotel->id }}" class="form-label">Star
                                                        Rating</label>
                                                    <select name="stars" id="stars{{ $hotel->id }}"
                                                        class="form-select" required>
                                                        <option value="">Select Star Rating</option>
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}"
                                                                {{ $hotel->stars == $i ? 'selected' : '' }}>
                                                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="check_in_time{{ $hotel->id }}"
                                                        class="form-label">Check-In Time</label>
                                                    <input type="time" name="check_in_time"
                                                        id="check_in_time{{ $hotel->id }}" class="form-control"
                                                        value="{{ old('check_in_time', \Carbon\Carbon::parse($hotel->check_in_time)->format('H:i')) }}"
                                                        required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="check_out_time{{ $hotel->id }}"
                                                        class="form-label">Check-Out Time</label>
                                                    <input type="time" name="check_out_time"
                                                        id="check_out_time{{ $hotel->id }}" class="form-control"
                                                        value="{{ old('check_out_time', \Carbon\Carbon::parse($hotel->check_out_time)->format('H:i')) }}"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="mt-4 d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary me-2">Update
                                                    Hotel</button>
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="modal fade" id="deleteModal{{ $hotel->id }}" tabindex="-1"
                            aria-labelledby="deleteModalLabel{{ $hotel->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <form action="{{ route('hotels.destroy', $hotel->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $hotel->id }}">Confirm
                                                Delete</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete the hotel
                                            <strong>{{ $hotel->name }}</strong>?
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
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No hotels found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="modal fade" id="addHotelModal" tabindex="-1" aria-labelledby="addHotelModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addHotelModalLabel">Add New Hotel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                        <form action="{{ route('hotels.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="user_id" class="form-label">Staff</label>
                                    <select name="user_id" id="user_id" class="form-select" required>
                                        <option value="">Select Staff</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->first_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="name" class="form-label">Hotel Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="stars" class="form-label">Star Rating</label>
                                    <select name="stars" class="form-select" required>
                                        <option value="">Select Star Rating</option>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}">{{ $i }}
                                                Star{{ $i > 1 ? 's' : '' }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="check_in_time" class="form-label">Check-In Time</label>
                                    <input type="time" name="check_in_time" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="check_out_time" class="form-label">Check-Out Time</label>
                                    <input type="time" name="check_out_time" class="form-control" required>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Add Hotel</button>
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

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
            $('#hotelsTable').DataTable({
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

</body>

</html>
