<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SchoolMS' }}</title>

    <link href="https://fonts.bunny.net/css?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0f172a;
            background: #eef2ff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%);
            color: #0f172a;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.96);
            color: #f8fafc;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 10px 40px rgba(15, 23, 42, 0.12);
        }

        .navbar .brand {
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .navbar .nav-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar a,
        .navbar button {
            color: #f8fafc;
            font-size: 0.95rem;
        }

        .navbar a:hover,
        .navbar button:hover {
            opacity: 0.92;
        }

        .container {
            max-width: 1180px;
            margin: 1.5rem auto 2.5rem;
            padding: 0 1rem 1rem;
        }

        .card {
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.12);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.06);
        }

        .card h1,
        .card h2 {
            margin-top: 0;
            margin-bottom: 0.75rem;
            color: #0f172a;
        }

        .grid {
            display: grid;
            gap: 1rem;
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            padding: 1.5rem;
            border-radius: 1rem;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .stat-card h2 {
            margin-bottom: 0.5rem;
            font-size: 1rem;
            color: #334155;
        }

        .stat-card p {
            margin: 0;
            font-size: 2.25rem;
            font-weight: 700;
            color: #0f172a;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: #2563eb;
            border: none;
            color: #ffffff;
            padding: 0.9rem 1.4rem;
            border-radius: 0.9rem;
            cursor: pointer;
            font-weight: 600;
            transition: transform 150ms ease, background-color 150ms ease, box-shadow 150ms ease;
        }

        .button:hover {
            background: #1e40af;
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.16);
        }

        .button.secondary {
            background: #475569;
        }

        .input,
        .select,
        .textarea {
            width: 100%;
            padding: 0.95rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.85rem;
            background: #f8fafc;
            color: #0f172a;
            margin-top: 0.45rem;
            font: inherit;
        }

        .textarea {
            min-height: 120px;
            resize: vertical;
        }

        label {
            display: block;
            margin-top: 1rem;
            font-size: 0.95rem;
            color: #334155;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .table-responsive {
            overflow-x: auto;
            border-radius: 1rem;
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.12);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 640px;
        }

        .table th,
        .table td {
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            padding: 1rem 1.1rem;
            text-align: left;
            color: #334155;
        }

        .table thead th {
            background: #f8fafc;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .table tbody tr:hover {
            background: rgba(37, 99, 235, 0.05);
        }

        .alert {
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            border-radius: 0.85rem;
            border: 1px solid transparent;
        }

        .alert.success {
            background: #ecfdf5;
            border-color: #bbf7d0;
            color: #166534;
        }

        .alert.error {
            background: #fee2e2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .small {
            font-size: 0.9rem;
            color: #64748b;
        }

        @media (min-width: 768px) {
            .grid-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .navbar {
                justify-content: center;
                text-align: center;
            }

            .container {
                margin: 1rem auto;
            }
        }

        /* Sidebar and active nav tweaks */
        .list-group-item {
            border: none;
            color: #334155;
        }

        .list-group-item.active {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }

        aside.bg-white {
            background: #fff;
        }
    </style>

</head>

<body>
    <div class="navbar">
        <div class="brand"><a href="{{ url('/') }}" style="color: #fff;">SchoolMS</a></div>
        <div class="nav-links">
        </div>
        <div class="nav-links">
            @auth
            <span class="small">{{ auth()->user()->name }}</span>
            @if(auth()->user()->isSuperAdmin() && session('school_context_id'))
            <form method="POST" action="{{ route('superadmin.clearContext') }}" style="display: inline; margin-left: 0.75rem;">
                @csrf
                <button class="button secondary" type="submit">Clear school context</button>
            </form>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 0.5rem;">
                @csrf
                <button class="button secondary" type="submit">Logout</button>
            </form>
            @else
            <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>

    <div class="d-flex">
        @auth
        <aside class="bg-white border-end navbar-collapse" style="min-width:220px; max-width:260px;" id="navbarNav">
            <div class="list-group list-group-flush">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house me-2"></i> Dashboard
                </a>
                <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Users
                </a>
                <a href="{{ route('academics.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('academics.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text me-2"></i> Academics
                </a>
                <a href="{{ route('finance.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('finance.*') ? 'active' : '' }}">
                    <i class="bi bi-currency-dollar me-2"></i> Finance
                </a>
                <a href="{{ route('cocurricular.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('cocurricular.*') ? 'active' : '' }}">
                    <i class="bi bi-award me-2"></i> Cocurricular
                </a>
                @auth
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('superadmin.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('superadmin.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock me-2"></i> Super Admin
                </a>
                @endif
                @endauth
            </div>
        </aside>
        @endauth

        <main class="flex-grow-1 p-4">
            <div class="container-fluid">
                @if (session('status'))
                <div class="alert success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @yield('content')
            </div>
        </main>

    </div>
    <footer>
        <div class="">
            <nav class="navbar navbar-expand">
                <p>&copy; 2023 SchoolMS. All rights reserved.</p>
                <ul class="navbar-nav">
                    <li class="nav-item ms-3"><i class="bi bi-facebook"></i></li>
                    <li class="nav-item ms-3"><i class="bi bi-tiktok"></i></li>
                    <li class="nav-item ms-3"><i class="bi bi-twitter"></i></li>
                    <li class="nav-item ms-3">Privacy Policy</li>
                    <li class="nav-item ms-3">About Us</li>
                    <li class="nav-item ms-3">Contact us</li>
                </ul>

            </nav>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>