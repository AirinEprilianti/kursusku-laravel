<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #7c3aed;
            --primary-dark: #5b21b6;
            --primary-light: #ede9fe;
            --background: #f8f7fc;
            --text: #2e2147;
            --border: #e8e1f3;
            --white: #ffffff;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif !important;
            background: var(--background) !important;
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* NAVBAR */
        .kn-nav {
            width: 100%;
            background: linear-gradient(100deg, #6020bd, #8038f5);
            box-shadow: 0 4px 15px rgba(91, 33, 182, 0.12);
        }

        .kn-inner {
            max-width: 1140px;
            width: 92%;
            min-height: 72px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .kn-brand {
            color: white !important;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .kn-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 24px;
        }

        .kn-links a {
            color: white !important;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: opacity 0.2s ease;
        }

        .kn-links a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        .kn-links a.kn-active {
            text-decoration: underline;
            text-underline-offset: 6px;
        }

        .kn-links form {
            margin: 0;
        }

        .kn-logout {
            background: none;
            border: none;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .kn-logout:hover {
            text-decoration: underline;
            opacity: 0.8;
        }

        /* AREA KONTEN */
        .page-main {
            width: 92%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 26px 0;
            min-height: calc(100vh - 72px);
        }

        /* CARD */
        .card,
        .course-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(91, 33, 182, 0.07);
        }

        /* FORM */
        .form-control,
        .form-select {
            border: 1px solid #ddd0f5;
            border-radius: 9px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.15);
        }

        /* TOMBOL */
        .btn-primary,
        .btn-success {
            color: white !important;
            background: linear-gradient(120deg, #7c3aed, #8b5cf6) !important;
            border-color: #7c3aed !important;
            border-radius: 9px;
        }

        .btn-primary:hover,
        .btn-success:hover {
            background: #5b21b6 !important;
        }

        /* ALERT SUKSES */
        .alert-success {
            background: #ede9fe !important;
            color: #5b21b6 !important;
            border: 1px solid #c4b5fd !important;
            border-radius: 12px;
            padding: 16px 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 1000px) {
            .kn-inner {
                flex-wrap: wrap;
                padding: 12px 0;
            }

            .kn-links {
                flex-wrap: wrap;
                justify-content: flex-start;
                gap: 14px;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 600px) {
            .kn-inner {
                min-height: 72px;
            }

            .kn-brand {
                font-size: 20px;
            }

            .kn-links {
                gap: 12px;
            }

            .kn-links a,
            .kn-logout {
                font-size: 13px;
            }

            .page-main {
                width: 94%;
                padding: 20px 0;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="kn-nav">
        <div class="kn-inner">

            <!-- LOGO -->
            <a class="kn-brand" href="{{ route('home') }}">
                KursusKu
            </a>

            <nav class="kn-links">

                <!-- BERANDA -->
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'kn-active' : '' }}">
                    Beranda
                </a>

                <!-- COURSES -->
                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'kn-active' : '' }}">
                    Courses
                </a>

                <!-- PENDAFTARAN PUBLIC -->
                <a href="{{ url('/pendaftaran-public') }}"
                   class="{{ request()->is('pendaftaran-public') ? 'kn-active' : '' }}">
                    Pendaftaran
                </a>

                <!-- MENU PENGUNJUNG -->
                @guest
                    <a href="{{ route('login') }}"
                       class="{{ request()->routeIs('login') ? 'kn-active' : '' }}">
                        Login
                    </a>
                @endguest

                <!-- MENU PENGGUNA LOGIN -->
                @auth

                    <!-- ENROLLMENT -->
                    <a href="{{ route('enrollments.create') }}"
                       class="{{ request()->routeIs('enrollments.*') ? 'kn-active' : '' }}">
                        Enrollment
                    </a>

                    <!-- DASHBOARD -->
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'kn-active' : '' }}">
                        Dashboard
                    </a>

                    <!-- PARTICIPANT KHUSUS ADMIN -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('participants.index') }}"
                           class="{{ request()->routeIs('participants.*') ? 'kn-active' : '' }}">
                            Participant
                        </a>
                    @endif

                    <!-- AKUN STAFF KHUSUS ADMIN -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('staff.index') }}"
                           class="{{ request()->routeIs('staff.*') ? 'kn-active' : '' }}">
                            Akun Staff
                        </a>
                    @endif

                    <!-- PROFIL -->
                    <a href="{{ route('profile') }}"
                       class="{{ request()->routeIs('profile') ? 'kn-active' : '' }}">
                        Profil
                    </a>

                    <!-- LOGOUT -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="kn-logout">
                            Logout
                        </button>
                    </form>

                @endauth

            </nav>
        </div>
    </header>

    <!-- KONTEN HALAMAN -->
    <main class="page-main">

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    @stack('scripts')

</body>
</html>