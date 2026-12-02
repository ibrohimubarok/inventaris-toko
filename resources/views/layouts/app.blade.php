<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventaris Toko')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Inventaris Toko</a>

            @auth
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
        @yield('content')
    </main>
</body>
</html>
