<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventaris Toko')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand navbar-dark bg-dark d-print-none">
        <div class="container">
            <a class="navbar-brand" href="/">Inventaris Toko</a>

            @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                           href="{{ route('categories.index') }}">Category</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}"
                           href="{{ route('items.index') }}">Item</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('stock.in.*') ? 'active' : '' }}"
                           href="{{ route('stock.in.create') }}">Stok Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('stock.out.*') ? 'active' : '' }}"
                           href="{{ route('stock.out.create') }}">Stok Keluar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('stock.history') ? 'active' : '' }}"
                           href="{{ route('stock.history') }}">Riwayat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                           href="{{ route('reports.low-stock') }}">Laporan</a>
                    </li>
                </ul>

                <form method="POST" action="/logout" class="d-flex align-items-center gap-3 mb-0">
                    @csrf
                    <span class="text-white">{{ Auth::user()->name }}</span>
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
            @endguest
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
