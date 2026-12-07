@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
    <div>
        <h2 class="fw-bold">Admin Dashboard</h2>
        <p class="text-secondary">
            Bienvenue dans votre espace d'administration.
        </p>
    </div>

    <span class="badge bg-primary p-2">Administration</span>
</div>

<!-- Statistics Cards -->
<div class="row g-4">

    <!-- Total Parkings -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Total Parkings</p>
                <h2 class="fw-bold text-primary">{{ $parkings }}</h2>
                <small class="text-secondary">Parkings enregistrés</small>
            </div>
        </div>
    </div>

    <!-- Total Reservations -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Total Reservations</p>
                <h2 class="fw-bold text-success">{{ $reservation }}</h2>
                <small class="text-secondary">Réservations enregistrées</small>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Total Users</p>
                <h2 class="fw-bold text-warning">{{ $users }}</h2>
                <small class="text-secondary">Utilisateurs inscrits</small>
            </div>
        </div>
    </div>

    <!-- Available Places -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Places disponibles</p>
                <h2 class="fw-bold text-danger">{{ $availablePlaces }}</h2>
                <small class="text-secondary">Places libres</small>
            </div>
        </div>
    </div>

    <!-- Reserved Places -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Places réservées</p>
                <h2 class="fw-bold text-info">{{ $reservedPlaces }}</h2>
                <small class="text-secondary">
                    Places actuellement réservées
                </small>
            </div>
        </div>
    </div>

</div>

<!-- Quick Actions -->
<div class="card border-0 shadow-sm rounded-4 mt-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Gestion du système</h5>

        <p class="text-secondary">
            Gérez les parkings et leurs places depuis votre espace administrateur.
        </p>

        <a href="{{ route('admin.parkings.index') }}"
           class="btn btn-primary px-4">
            Gérer les Parkings
        </a>

    </div>
</div>
<script>
    setTimeout(function () {
        window.location.reload();
    }, 30000);
</script>

@endsection