<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Produk')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <div class="site-shell topbar-inner">
            <a class="brand" href="{{ route('produk.index') }}">Katalog Produk</a>

            <nav class="nav-actions">
                <a href="{{ route('produk.index') }}" class="button button-outline">Produk</a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.index') }}" class="button button-soft">Admin</a>
                    @endif

                    <span>Hi, {{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="button button-danger" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="button button-primary">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="site-shell">
            @if(session('success'))
                <div class="flash flash-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="flash flash-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>