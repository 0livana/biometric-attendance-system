<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | DOU Attendance System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #173b70;
            --sidebar-bg: #14243a;
        }

        body {
            background: #f4f6f9;
            color: #263445;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 1030;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .brand {
            color: white;
            font-size: 19px;
            font-weight: 700;
            text-decoration: none;
        }

        .sidebar-label {
            color: #8fa1b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 20px 20px 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #c4cfdd;
            text-decoration: none;
            padding: 11px 20px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #263d5b;
            color: white;
        }

        .topbar {
            background: white;
            min-height: 70px;
            border-bottom: 1px solid #e8ebef;
        }

        .stat-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .content-wrapper {
            padding: 28px;
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-wrapper {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('partials.sidebar')

    <div class="main-content">

        @include('partials.topbar')

        <main class="content-wrapper">
            @yield('content')
        </main>

    </div>

    @stack('scripts')

</body>
</html>