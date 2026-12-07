<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Parking Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

   <nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            Smart Parking Admin
        </a>

        <div class="d-flex gap-2 align-items-center">

            <a href="{{ route('admin.parkings.index') }}"
               class="btn btn-primary">
                Parkings
            </a>

            <a href="{{ route('admin.reservations.index') }}"
               class="btn btn-success">
                Réservations
            </a>
             <a href="{{ route('admin.dashboard') }}"
               class="btn btn-success">
                Dashboard
            </a>
             <a href="{{ route('admin.users.index') }}"
               class="btn btn-success">
                User
            </a>

            <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-danger">
        Déconnexion
    </button>
</form>

        </div>
    </div>
</nav>

    <main class="container py-4">
        @yield('content')
    </main>

</body>
</html>