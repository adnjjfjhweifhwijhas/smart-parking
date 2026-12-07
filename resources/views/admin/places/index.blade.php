@extends('layouts.admin')

@section('content')

<div class="container py-5">

    <!-- Titre -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Gestion des places</h2>
            <p class="text-muted mb-0">
                Parking : {{ $parking->name }}
            </p>
        </div>

        <a href="{{ route('admin.places.create', $parking->id) }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Ajouter une place
        </a>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Messages d'erreur -->
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Tableau -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Liste des places</h5>
        </div>

        <div class="card-body">

            @if($places->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Numéro</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($places as $place)

                                <tr>
                                    <td>{{ $place->id }}</td>

                                    <td class="fw-bold">
                                        {{ $place->place_number }}
                                    </td>

                                   <td>
    @if($place->status == 'occupied')

        <span class="badge bg-danger">
            Occupée
        </span>

    @elseif($place->reservations->isNotEmpty())

        <span class="badge bg-warning text-dark">
            Réservée
        </span>

    @else

        <span class="badge bg-success">
            Disponible
        </span>

    @endif
</td>

                                    <!-- Actions -->
                                    <td>
                                        <a href="{{ route('admin.places.edit', $place->id) }}"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                            Modifier
                                        </a>

                                        <form action="{{ route('admin.places.destroy', $place->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cette place ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>

                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="text-center py-5">
                    <i class="bi bi-car-front text-secondary"
                       style="font-size: 50px;"></i>

                    <h5 class="mt-3">Aucune place disponible</h5>

                    <p class="text-muted">
                        Ce parking ne contient aucune place pour le moment.
                    </p>

                    <a href="{{ route('admin.places.create', $parking->id) }}"
                       class="btn btn-primary">
                        Ajouter la première place
                    </a>
                </div>

            @endif

        </div>
    </div>

    <!-- Retour -->
    <a href="{{ route('admin.parkings.index') }}"
       class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left"></i>
        Retour aux parkings
    </a>

</div>
<script>
    setTimeout(function () {
        window.location.reload();
    }, 30000);
</script>
@endsection