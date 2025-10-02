<!DOCTYPE html>
<html>
<head>
    <title>CRUD Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 230px;
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #333;
            font-weight: 500;
            padding: 12px 20px;
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #0d6efd;
            color: #fff;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
        .navbar {
            border-bottom: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">
        <h5 class="text-primary mb-4 text-center"><i class="bi bi-person-badge"></i> Menu</h5>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->is('karyawan*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Karyawan
                </a>
            </li>
            <li>
                <a href="{{ route('divisi.index') }}" class="nav-link {{ request()->is('divisi*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i> Divisi
                </a>
            </li>
        </ul>

        @auth
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button class="btn btn-outline-danger w-100 mt-3">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
        @endauth
    </div>

    <!-- Main Content -->
    <div class="content">
        <nav class="navbar navbar-light bg-light mb-4 px-3 rounded">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('karyawan.index') }}">CRUD Karyawan</a>
        </nav>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
