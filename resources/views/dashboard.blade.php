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
            color: black !important;
        }

        .fc .fc-col-header-cell-cushion {
            color: black !important;
        }

        .fc-event {
            color: black !important;
            background-color: white !important;
            border-color: black !important;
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
        <h1>Dashboard</h1>

        <div class="row">
            @if (auth()->user()->role && in_array(auth()->user()->role->role_name, ['admin', 'staff']))
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <img src="{{ asset('images/schedule.jpeg') }}" class="rounded-circle" width="50"
                                height="50" style="object-fit: cover; margin-right: 15px;">
                            <div>
                                <h5 class="card-title">Active Booking</h5>
                                <p class="card-text"><strong>{{ $bookingCount ?? 'N/A' }}</strong> booking</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <img src="{{ asset('images/staff.jpg') }}" class="rounded-circle" width="50"
                                height="50" style="object-fit: cover; margin-right: 15px;">
                            <div>
                                <h5 class="card-title">Active Guest</h5>
                                <p class="card-text"><strong>{{ $guestCount ?? 'N/A' }}</strong> guest</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <img src="{{ asset('images/bed.png') }}" class="rounded-circle" width="50"
                            height="50" style="object-fit: cover; margin-right: 15px;">
                        <div>
                            <h5 class="card-title">Available Rooms</h5>
                            <p class="card-text">
                                <strong>{{ $availableRooms }}/{{ $totalRooms }}</strong> rooms
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">
            <div class="col-md-12 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Calendar</h5>
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            @if (auth()->user()->role &&
                    (auth()->user()->role->role_name === 'admin' || auth()->user()->role->role_name === 'staff'))
                <div class="col-md-12 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Add Reminder</h5>
                            <form id="eventForm">
                                <div class="form-group">
                                    <label for="eventTitle">Event Title</label>
                                    <input type="text" class="form-control" id="eventTitle" required>
                                </div>
                                <div class="form-group">
                                    <label for="eventDate">Event Date and Time</label>
                                    <input type="datetime-local" class="form-control" id="eventDate" required>
                                </div>
                                <div class="form-group">
                                    <label for="eventDescription">Event Description</label>
                                    <textarea class="form-control" id="eventDescription"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3"
                                    style="background-color: grey; color: white;">Add Reminder</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: '/events',
                eventBackgroundColor: 'white',
                eventTextColor: 'green',

                eventClick: function(info) {
                    var eventId = info.event.id;
                    var userRole = "{{ auth()->user()->role->role_name }}";

                    var eventDetails = `
                <h5>Event Name: ${info.event.title}</h5>
                <p><strong>Date and Time:</strong> ${info.event.start.toLocaleString()}</p>
                <p><strong>Description:</strong> ${info.event.extendedProps.description || 'No description available'}</p>
            `;

                    if (userRole === 'teacher') {
                        showEventDetailsModal(eventDetails);
                    } else {
                        if (confirm('Do you want to delete this event?')) {
                            deleteEvent(eventId, info.event);
                        }
                    }
                }
            });
            calendar.render();

            document.getElementById('eventForm').addEventListener('submit', function(event) {
                event.preventDefault();

                var title = document.getElementById('eventTitle').value;
                var date = document.getElementById('eventDate').value;
                var description = document.getElementById('eventDescription').value;

                var eventData = {
                    title: title,
                    start: date,
                    description: description
                };

                fetch('/events', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify(eventData)
                    })
                    .then(response => response.json())
                    .then(data => {
                        calendar.addEvent({
                            id: data.id,
                            title: data.title,
                            start: data.start,
                            description: data.description,
                            eventBackgroundColor: 'white',
                            eventTextColor: 'green',

                        });
                        document.getElementById('eventForm').reset();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            });
        });

        function showEventDetailsModal(eventDetails) {

            var modalHTML = `
        <div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="eventDetailsModalLabel">Event Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        ${eventDetails}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    `;

            document.body.insertAdjacentHTML('beforeend', modalHTML);

            var modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
            modal.show();

            document.getElementById('eventDetailsModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        }

        function deleteEvent(eventId, eventObj) {
            if (confirm('Are you sure you want to delete this event?')) {
                fetch(`/events/${eventId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.message === 'Event deleted successfully') {
                            eventObj.remove();
                            alert('Event deleted successfully');
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

</body>

</html>
