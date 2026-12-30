<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Welcome') | {{ config('app.name', 'TaskTrack') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/tasktrack.css') }}" rel="stylesheet">
    @vite('resources/js/app.js')
    @auth
    <meta name="user-id" content="{{ auth()->id() }}">
    @endauth
</head>
<body class="app-shell">
    <div id="notification-toast-container"
     class="toast-container position-fixed top-0 end-0 p-3"
     aria-live="polite"
     aria-atomic="true"
     style="z-index: 1090;">
    </div>
    <nav class="navbar navbar-expand-lg app-navbar">
        <div class="container app-container">
            <a class="navbar-brand app-brand" href="{{ route('home') }}">
                <span class="app-brand-mark" aria-hidden="true"><span></span></span>
                <span>Task<span class="app-brand-accent">Track</span></span>
            </a>

            <button class="navbar-toggler app-navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#tasktrack-navbar" aria-controls="tasktrack-navbar" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="tasktrack-navbar">
                <div class="navbar-nav align-items-lg-center gap-lg-3 app-navbar-links">
                @auth
                    <a href="{{ route('dashboard') }}" class="app-nav-link">Dashboard</a>
                    <a href="{{ route('projects.index') }}" class="app-nav-link">My projects</a>
                    @if (auth()->user()->hasPermission('users.manage_roles') || auth()->user()->hasPermission('roles.manage_permissions'))
                        <a href="{{ route('management.index') }}" class="app-nav-link">Access control</a>
                    @endif
                    @php($unreadCount = auth()->user()->unreadNotifications()->count())
                        <a href="{{ route('notifications.index') }}"
                        class="app-nav-link d-inline-flex align-items-center gap-1"
                        aria-label="Notifications">
                           
                            <span>Notifications</span>

                            <span id="unread-notification-count"
                                class="badge rounded-pill text-bg-success {{ $unreadCount === 0 ? 'd-none' : '' }}">
                                {{ $unreadCount }}
                            </span>
                        </a>
                   <a href="{{ route('profile.edit') }}" class="btn btn-nav-quiet"> <span class="app-user-name">{{ auth()->user()->name }}</span></a>
                    <form method="POST" action="{{ route('logout') }}" class="app-logout-form">
                        @csrf
                        <button type="submit" class="btn btn-nav-quiet">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="app-nav-link">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
                @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container app-container app-main">
        @if (session('success'))
            <div class="alert app-alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('click', function (event) {
            const toggle = event.target.closest('[data-password-toggle]');

            if (!toggle) {
                return;
            }

            const input = document.getElementById(toggle.dataset.passwordToggle);
            const shouldShow = input.type === 'password';
            input.type = shouldShow ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(shouldShow));
            toggle.setAttribute('aria-label', `${shouldShow ? 'Hide' : 'Show'} ${input.name === 'password_confirmation' ? 'confirm password' : 'password'}`);
        });
    </script>
</body>
</html>
