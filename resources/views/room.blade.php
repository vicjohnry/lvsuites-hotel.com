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
            <h1>Room Management</h1>

            <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                <i class="bi bi-file-earmark-plus"></i> Add Room
            </button>

        </div>

        <div class="table-responsive">
            <table id="roomsTable" class="table table-striped table-bordered mt-3">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Room Number</th>
                        <th>Hotel</th>
                        <th>Room Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rooms as $room)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $room->room_number }}</td>
                            <td>{{ $room->hotel->name }}</td>
                            <td>{{ $room->roomType->name }}</td>
                            <td>
                                @if ($room->bookings->isNotEmpty())
                                    <span class="badge bg-danger">Booked</span>
                                @else
                                    <span class="badge bg-success">Available</span>
                                @endif
                            </td>

                            {{-- <td>{{ $room->status }}</td> --}}
                            <td>

                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#editRoomModal{{ $room->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>


                                {{-- <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteRoomModal{{ $room->id }}" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button> --}}

                                @if (auth()->user()->role && auth()->user()->role->role_name === 'admin')
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteRoomModal{{ $room->id }}" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                @endif

                            </td>

                        </tr>
                        <div class="modal fade" id="editRoomModal{{ $room->id }}" tabindex="-1"
                            aria-labelledby="editRoomModalLabel{{ $room->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editRoomModalLabel{{ $room->id }}">Edit
                                                Room</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row g-3">

                                                <div class="col-md-6">
                                                    <label class="form-label">Hotel</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $room->hotel->name }}" readonly>
                                                    <input type="hidden" name="hotel_id"
                                                        value="{{ $room->hotel_id }}">
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="room_type_id{{ $room->id }}"
                                                        class="form-label">Room Type</label>
                                                    <select name="room_type_id" id="room_type_id{{ $room->id }}"
                                                        class="form-select" required>
                                                        <option value="">Select Room Type</option>
                                                        @foreach ($roomTypes as $type)
                                                            @php
                                                                $isUsed = $rooms->contains(function ($r) use (
                                                                    $type,
                                                                    $room,
                                                                ) {
                                                                    return $r->room_type_id == $type->id &&
                                                                        $r->id !== $room->id;
                                                                });
                                                            @endphp
                                                            <option value="{{ $type->id }}"
                                                                {{ $room->room_type_id == $type->id ? 'selected' : '' }}
                                                                {{ $isUsed ? 'disabled' : '' }}>
                                                                {{ $type->name }}
                                                                {{ $isUsed ? '(Already Used)' : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="room_number{{ $room->id }}"
                                                        class="form-label">Room Number</label>
                                                    <input type="text" name="room_number"
                                                        id="room_number{{ $room->id }}"
                                                        class="form-control @error('room_number') is-invalid @enderror"
                                                        maxlength="10"
                                                        value="{{ old('room_number', $room->room_number) }}" required>
                                                    @error('room_number')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="status{{ $room->id }}"
                                                        class="form-label">Status</label>
                                                    <select name="status" id="status{{ $room->id }}"
                                                        class="form-select" required>
                                                        <option value="">Select Status</option>
                                                        <option value="available"
                                                            {{ $room->status == 'available' ? 'selected' : '' }}>
                                                            Available</option>
                                                        <option value="booked"
                                                            {{ $room->status == 'booked' ? 'selected' : '' }}>
                                                            Booked</option>
                                                        <option value="maintenance"
                                                            {{ $room->status == 'maintenance' ? 'selected' : '' }}>
                                                            Maintenance</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer mt-3">
                                            <button type="submit" class="btn btn-secondary">Update Room</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="deleteRoomModal{{ $room->id }}" tabindex="-1"
                            aria-labelledby="deleteRoomModalLabel{{ $room->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="deleteRoomModalLabel{{ $room->id }}">
                                                Delete Room</h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete room
                                            <strong>{{ $room->room_number }}</strong>?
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

        <div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('room.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addRoomModalLabel">Add New Room</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">Hotel</label>
                                    <input type="text" class="form-control" value="{{ $hotels->first()->name }}"
                                        readonly>
                                    <input type="hidden" name="hotel_id" value="{{ $hotels->first()->id }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="room_type_id" class="form-label">Room Type</label>
                                    <select name="room_type_id" id="room_type_id" class="form-select" required>
                                        <option value="">Select Room Type</option>
                                        @foreach ($roomTypes as $type)
                                            @php
                                                $isUsed = $rooms->contains('room_type_id', $type->id);
                                            @endphp
                                            <option value="{{ $type->id }}" {{ $isUsed ? 'disabled' : '' }}>
                                                {{ $type->name }} {{ $isUsed ? '(Already Used)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="room_number" class="form-label">Room Number</label>
                                    <input type="text" name="room_number" id="room_number"
                                        class="form-control @error('room_number') is-invalid @enderror" maxlength="10"
                                        required value="{{ old('room_number') }}">
                                    @error('room_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="">Select Status</option>
                                        <option value="available">Available</option>
                                        <option value="booked">Booked</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer mt-3">
                            <button type="submit" class="btn btn-secondary">Add Room</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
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
            $('#roomsTable').DataTable({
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

    @if (session('showAddRoomModal'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var myModal = new bootstrap.Modal(document.getElementById('addRoomModal'));
                myModal.show();
            });
        </script>
    @endif

</body>

</html>
