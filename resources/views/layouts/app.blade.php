<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="SimplePOS Laravel workspace for managing customer and user accounts."
    >

    <title>{{ $title ?? 'SimplePOS' }} | SimplePOS</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container navigation">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">S</span>

                <span class="brand-text">
                    <strong>SimplePOS</strong>
                    <small>Laravel workspace</small>
                </span>
            </a>

            <nav class="nav-links" aria-label="Primary navigation">
                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'active' : '' }}"
                >
                    Home
                </a>

                <a
                    href="{{ route('customers.index') }}"
                    class="{{ request()->routeIs('customers.*') ? 'active' : '' }}"
                >
                    Customers
                </a>

                <a
                    href="{{ route('users.index') }}"
                    class="{{ request()->routeIs('users.*') ? 'active' : '' }}"
                >
                    Users
                </a>

                <a
                    href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'active' : '' }}"
                >
                    About
                </a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <div>
                <strong>SimplePOS</strong>
                <p>Laravel POS Foundations</p>
            </div>

            <p>&copy; {{ date('Y') }} SimplePOS</p>
        </div>
    </footer>
</body>
</html>