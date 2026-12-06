<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>J2M Admin - @yield('title', 'Dashboard')</title>

    {{-- Bootstrap dan CSS lokal melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- DataTables lokal --}}
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">

    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .admin-sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #151515;
            color: white;
            border-right: 3px solid #dc3545;
            z-index: 1000;
        }

        .brand {
            padding: 25px 15px;
            text-align: center;
            border-bottom: 1px solid #444;
        }

        .brand span {
            color: #dc3545;
        }

        .admin-sidebar .nav-link {
            color: white;
            padding: 13px 22px;
            margin: 4px 12px;
            border-radius: 6px;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: #dc3545;
            color: white;
        }

        .admin-content {
            margin-left: 250px;
            padding: 25px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 22px;
            border-radius: 10px;
            border-left: 4px solid #dc3545;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }

        .btn-danger {
            background: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background: #bb2d3b;
            border-color: #bb2d3b;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .admin-content {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                gap: 12px;
                flex-wrap: wrap;
            }

            .content-card {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    {{-- Sidebar --}}
    <aside class="admin-sidebar">

        <div class="brand">
            <h4 class="fw-bold mb-1">
                <span>J2M</span> ADMIN
            </h4>
            <small>Custom Jok Motor</small>
        </div>

        <ul class="nav flex-column mt-4">

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.home') }}">
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.projects.index') }}">
                    Project
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.users.index') }}">
                    Users
                </a>
            </li>

        </ul>

        <div class="p-3 mt-4">

            <a href="{{ url('/') }}"
               class="btn btn-outline-light w-100 mb-2">
                Kembali ke Home
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger w-100">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    {{-- Konten utama --}}
    <main class="admin-content">

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fw-bold mb-1">
                    @yield('title', 'Dashboard')
                </h4>

                <small class="text-secondary">
                    J2M Custom Jok Motor
                </small>
            </div>

            <span class="fw-semibold">
                Halo, {{ Auth::user()?->name ?? 'Admin' }}
            </span>

        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- Isi halaman --}}
        <div class="content-card">
            @yield('content')
        </div>

    </main>

    {{-- JavaScript lokal --}}
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>

    @stack('scripts')

</body>
</html>