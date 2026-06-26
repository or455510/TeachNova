<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TechNova Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetsDashboard/fontAwesome/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsDashboard/css/technova-dashboard.css') }}">
</head>

<body class="tn-admin">
    <div class="tn-shell">
        @include('layout.sid_bar')

        <main class="tn-main">
            <header class="tn-topbar">
                <div>
                    <span class="tn-page-kicker">TechNova Store</span>
                    <h1 class="tn-page-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="tn-topbar-user">
                    <span class="tn-user-pill">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="tn-btn tn-btn-soft" type="submit">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            @if (session('success'))
                <div class="tn-alert tn-alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="tn-alert tn-alert-danger">
                    <ul class="tn-error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>

</html>
