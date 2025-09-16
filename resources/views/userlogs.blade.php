<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCS DocuSys </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Custom styles for better appearance */
        /* body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        } */

.header {
    background: linear-gradient(135deg, #28a745, #7df58a);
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
    background-color: #d4edda;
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

/* .sidebar a.active {
    color: #271212;
    background-color: #007bff;
} */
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

    </style>
</head>
<body>

<div class="header d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="40">
            <span class="ms-2" style="font-size: 18px; font-weight: bold; color: #343a40;">Document Monitoring and Local Archiving System</span>
        </div>

        <div class="d-flex align-items-center">
            <span id="dateTime" class="me-3" style="font-size: 14px; color: #343a40;"></span>

            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    @if(Auth::user()->profilePicture && Auth::user()->profilePicture->file_path)
                        <img src="{{ asset('storage/' . Auth::user()->profilePicture->file_path) }}" class="rounded-circle" width="30" height="30" style="object-fit: cover; margin-right: 8px;" id="dropdownAvatar">
                    @else
                        <img src="{{ asset('images/default-avatar.jpg') }}" class="rounded-circle" width="30" height="30" style="object-fit: cover; margin-right: 8px;" id="dropdownAvatar">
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
            const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            const dateTimeString = now.toLocaleString('en-US', options);
            document.getElementById('dateTime').textContent = dateTimeString;
        }

        setInterval(updateDateTime, 1000);

        updateDateTime();
    </script>

<div class="sidebar">
    <ul class="list-unstyled">
        <li>
            <a class="d-block py-2 px-3 {{ request()->routeIs('account') ? 'active' : '' }}" href="{{ route('account') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li>
            <a class="d-block py-2 px-3 {{ request()->routeIs('document') ? 'active' : '' }}" href="{{ route('document') }}">
                <i class="fas fa-file-alt"></i> Document
            </a>
        </li>

        @if(auth()->user()->role)
        @if(auth()->user()->role->role_name === 'admin' || auth()->user()->role->role_name === 'staff')
            @php
                $reportActive = request()->routeIs('teacher') || request()->routeIs('staff.*') || request()->routeIs('doc');
            @endphp
            <li class="nav-item">
                <a class="d-block py-2 px-3 {{ $reportActive ? 'active' : '' }}" href="#" id="collapseReportsLink"
                   data-toggle="collapse" data-target="#collapseReports"
                   aria-expanded="{{ $reportActive ? 'true' : 'false' }}"
                   aria-controls="collapseReports">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
                <div id="collapseReports" class="collapse {{ $reportActive ? 'show' : '' }}">
                    <div class="list-group">
                        <a class="list-group-item list-group-item-action {{ request()->routeIs('teacher') ? 'active' : '' }}" href="{{ route('teacher') }}">
                            <i class="fas fa-chalkboard-teacher me-2" style="font-size: 18px;"></i> Teachers
                        </a>
                        <a class="list-group-item list-group-item-action {{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">
                            <i class="fas fa-users me-2" style="font-size: 18px;"></i> Staff
                        </a>

                        @if(auth()->user()->role->role_name === 'admin')
                            <a class="list-group-item list-group-item-action {{ request()->routeIs('doc') ? 'active' : '' }}" href="{{ route('doc') }}">
                                <i class="fas fa-file-pdf me-2" style="font-size: 18px;"></i> Documents
                            </a>
                        @endif
                    </div>
                </div>
            </li>
        @endif
        @endif

        @if(auth()->user()->role && auth()->user()->role->role_name === 'admin')
            @php
                $logsActive = request()->routeIs('userlogs') || request()->routeIs('report');
            @endphp
            <li class="nav-item">
                <a class="d-block py-2 px-3 {{ $logsActive ? 'active' : '' }}" href="#" id="collapseLogsLink"
                   data-toggle="collapse" data-target="#collapseLogs"
                   aria-expanded="{{ $logsActive ? 'true' : 'false' }}"
                   aria-controls="collapseLogs">
                    <i class="fas fa-history"></i> Logs
                </a>
                <div id="collapseLogs" class="collapse {{ $logsActive ? 'show' : '' }}">
                    <div class="list-group">
                        <a class="list-group-item list-group-item-action {{ request()->routeIs('userlogs') ? 'active' : '' }}" href="{{ route('userlogs') }}">
                            <i class="fas fa-user"></i> User
                        </a>
                        <a class="list-group-item list-group-item-action {{ request()->routeIs('report') ? 'active' : '' }}" href="{{ route('report') }}">
                            <i class="fas fa-upload"></i> Document
                        </a>
                    </div>
                </div>
            </li>
            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
        @endif

        @if(auth()->user()->role && in_array(auth()->user()->role->role_name, ['admin', 'staff']))
            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('archive') ? 'active' : '' }}" href="{{ route('archive') }}">
                    <i class="fas fa-archive"></i> Archive
                </a>
            </li>
        @endif

        @if(auth()->user()->role && (auth()->user()->role->role_name === 'admin' || auth()->user()->role->role_name === 'staff'))
            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('category') ? 'active' : '' }}" href="{{ route('category') }}">
                    <i class="fas fa-th-list"></i> Category
                </a>
            </li>
        @endif

        @if(auth()->user()->role && auth()->user()->role->role_name === 'teacher')
            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('templates.show') ? 'active' : '' }}" href="{{ route('templates.show') }}">
                    <i class="fas fa-archive"></i> Templates
                </a>
            </li>
            <li>
                <a class="d-block py-2 px-3 {{ request()->routeIs('memorandums.show') ? 'active' : '' }}" href="{{ route('memorandums.show') }}">
                    <i class="fas fa-archive"></i> Issuance
                </a>
            </li>
        @endif
    </ul>
</div>

<div class="main-content">
    <h2>User Logs</h2>

    <div class="table-responsive">
        <table id="documentsTable" class="table table-striped table-bordered mt-3">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>Login</th>
                    <th>Logout</th>
                    <th>Ip address</th>
                    <th>User agent</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user_login_logs as $log)
                    <tr>
                        <td>{{ $log->user->first_name ?? 'Guest' }} {{ $log->user->last_name ?? '' }}</td>
                        <td>{{ $log->login_time->format('Y-m-d h:i:s A') }}</td>
                        <td>{{ $log->logout_time ? $log->logout_time->format('Y-m-d h:i:s A') : 'N/A' }}</td>
                        <td>{{ $log->ip_address }}</td>
                        <td>{{ $log->user_agent }}</td>
                        <td>{{ ucfirst($log->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No logs available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#documentsTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true
        });
    });
</script>
</body>
</html>
