<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel Projekt')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <header class="bg-light p-3 mb-4 border-bottom">
        <div class="container">
            <h1>ECW-SSH-Dashboard</h1>
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projekte') ? 'active' : '' }}" href="{{ route('projekte.index') }}">Projekte</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projekte.information') ? 'active' : '' }}" href="{{ route('projekte.information') }}">Projekt Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mysql-logins.*') ? 'active' : '' }}" href="{{ route('mysql-logins.index') }}">MySQL Logins</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('db-backups.*') ? 'active' : '' }}" href="{{ route('db-backups.index') }}">Datenbank-Backups</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container mb-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
