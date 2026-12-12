<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Klinik Sehat')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --navy: #172554;
            --background: #f4f7fc;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e8edf5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .main-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 13px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy) !important;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eaf1ff;
            color: var(--primary);
            font-size: 21px;
        }

        .navbar-nav {
            align-items: center;
            gap: 5px;
        }

        .navbar-nav .nav-link {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 13px !important;
            border-radius: 9px;
            transition: all 0.2s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary);
            background: #eff6ff;
        }

        .navbar-nav .nav-link.active {
            color: var(--primary);
            background: #eff6ff;
        }

        .user-info {
            color: var(--navy);
            background: #f1f5f9;
            padding: 9px 13px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        .logout-btn {
            border: 0;
            background: #fff1f2;
            color: #e11d48;
            border-radius: 9px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: #ffe4e6;
            color: #be123c;
        }

        /* MAIN CONTENT */
        main.container {
            width: 100%;
            max-width: 1320px;
            padding: 35px 24px 45px;
            flex: 1;
        }

        .content-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(15, 23, 42, 0.035);
            min-height: 350px;
        }

        h1 {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.8px;
            margin-bottom: 8px;
        }

        h2, h3, h4, h5 {
            color: var(--navy);
            font-weight: 700;
        }

        /* FORM */
        .form-label {
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #dce3ed;
            border-radius: 9px;
            padding: 10px 13px;
            font-size: 13px;
            color: var(--text);
            min-height: 42px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #93b4ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        /* BUTTON */
        .btn {
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-secondary {
            background: #64748b;
            border-color: #64748b;
        }

        /* TABLE */
        .table {
            color: var(--text);
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 12px;
            border-color: #edf1f6;
        }

        .table tbody tr:hover {
            background: #f8fbff;
        }

        /* ALERT */
        .alert {
            border: 0;
            border-radius: 10px;
            font-size: 13px;
        }

        /* PAGINATION */
        .pagination {
            gap: 4px;
        }

        .page-link {
            border: 0;
            border-radius: 7px !important;
            color: var(--primary);
            font-size: 13px;
        }

        .page-item.active .page-link {
            background: var(--primary);
        }

        /* FOOTER */
        footer {
            color: var(--muted);
            text-align: center;
            padding: 22px 15px;
            font-size: 12px;
            border-top: 1px solid var(--border);
            background: #ffffff;
        }

        /* RESPONSIVE */
        @media (max-width: 991.98px) {
            .navbar-nav {
                align-items: stretch;
                padding-top: 15px;
                gap: 3px;
            }

            .navbar-nav .nav-link {
                padding: 11px 13px !important;
            }

            .user-info {
                margin: 8px 0;
            }

            .content-card {
                padding: 20px;
            }

            main.container {
                padding: 22px 15px 30px;
            }
        }

        @media (max-width: 575.98px) {
            h1 {
                font-size: 21px;
            }

            .content-card {
                padding: 16px;
                border-radius: 13px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg main-navbar">
    <div class="container">

        <a class="navbar-brand" href="{{ url('/dashboard') }}">
            <span class="brand-icon">✚</span>
            <span>Klinik Sehat</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                @auth

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    @if (Auth::user()->role === 'admin')

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                               href="{{ route('users.index') }}">
                                Manajemen User
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}"
                               href="{{ route('pasien.index') }}">
                                Pasien
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dokter*') ? 'active' : '' }}"
                               href="{{ url('/dokter') }}">
                                Dokter
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('poli*') ? 'active' : '' }}"
                               href="{{ url('/poli') }}">
                                Poli
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('registrasi*') ? 'active' : '' }}"
                               href="{{ route('registrasi.index') }}">
                                Registrasi
                            </a>
                        </li>

                    @endif

                    @if (Auth::user()->role === 'registration')

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}"
                               href="{{ route('pasien.index') }}">
                                Pasien
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('registrasi*') ? 'active' : '' }}"
                               href="{{ route('registrasi.index') }}">
                                Registrasi
                            </a>
                        </li>

                    @endif

                    @if (Auth::user()->role === 'doctor')

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('registrasi*') ? 'active' : '' }}"
                               href="{{ route('registrasi.index') }}">
                                Registrasi
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pemeriksaan.*') ? 'active' : '' }}"
                               href="{{ route('pemeriksaan.index') }}">
                                Pemeriksaan
                            </a>
                        </li>

                    @endif

                    <li class="nav-item">
                        <span class="user-info d-inline-block">
                            ◉ {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">
                                Logout ↗
                            </button>
                        </form>
                    </li>

                @else

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>

<main class="container">
    <div class="content-card">
        @yield('content')
    </div>
</main>

<footer>
    &copy; {{ date('Y') }} Klinik Sehat. Sistem Informasi Manajemen Klinik.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
