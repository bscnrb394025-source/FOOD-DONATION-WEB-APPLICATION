<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'FoodShare' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f8fa;
        }

        .hero {
            padding: 80px 0;
        }

        .card {
            border: 0;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        .status {
            font-size: .8rem;
        }

        .navbar-brand {
            font-weight: 700;
        }

        .metric {
            font-size: 2rem;
            font-weight: 700;
        }

        .notification-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .notification-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 50px;
            background: #dc3545;
            color: white;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom">

    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            FoodShare
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#nav"
            aria-controls="nav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            ☰
        </button>

        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                @if(auth()->check())

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link notification-link"
                           href="{{ route('notifications.index') }}">

                            🔔 Notifications

                            @php
                                $unreadNotifications = auth()->user()
                                    ->notifications()
                                    ->where('read_status', false)
                                    ->count();
                            @endphp

                            @if($unreadNotifications > 0)
                                <span class="notification-count">
                                    {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                                </span>
                            @endif

                        </a>
                    </li>

                    @if(auth()->user()->role === 'donor')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('donations.create') }}">
                                Post Donation
                            </a>
                        </li>

                    @endif

                    @if(auth()->user()->role === 'admin')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.index') }}">
                                Admin
                            </a>
                        </li>

                    @endif

                    <li class="nav-item ms-lg-2">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button class="btn btn-outline-dark btn-sm">
                                Logout
                            </button>
                        </form>

                    </li>

                @else

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-success btn-sm ms-lg-2"
                           href="{{ route('register') }}">
                            Register
                        </a>
                    </li>

                @endif

            </ul>

        </div>

    </div>

</nav>

<main class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

</body>
</html>
