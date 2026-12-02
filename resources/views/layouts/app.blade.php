<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Real Estate Exchange')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">Real Estate Exchange</a>

            <nav class="nav-links">
                @auth
                    <a href="{{ route('properties.index') }}"
                       class="nav-link {{ request()->routeIs('properties.index') ? 'active' : '' }}">
                        All Listings
                    </a>
                    <a href="{{ route('properties.my') }}"
                       class="nav-link {{ request()->routeIs('properties.my') ? 'active' : '' }}">
                        My Listings
                    </a>
                    <a href="{{ route('properties.create') }}"
                       class="nav-link {{ request()->routeIs('properties.create') ? 'active' : '' }}">
                        Add Listing
                    </a>
                    <span class="nav-user">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
