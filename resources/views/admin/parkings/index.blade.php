@extends('layouts.admin')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des Parkings</h2>

        <a href="{{ route('admin.parkings.create') }}"
           class="btn btn-primary">
            Ajouter un parking
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>Total places</th>
                            <th>Available places</th>
                            <th>Price per hour</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($parkings as $parking)

                            <tr>
                                <td>{{ $parking->id }}</td>
                                <td>{{ $parking->name }}</td>
                                <td>{{ $parking->address }}</td>
                                <td>{{ $parking->city }}</td>
                                <td>{{ $parking->total_places }}</td>
                                <td>{{ $parking->available_places }}</td>
                                <td>{{ $parking->price_per_hour }} DH</td>

                                <td>
                                    <a href="{{ route('admin.parkings.edit', $parking->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Modifier
                                    </a>

                                    <a href="{{ route('admin.places.index', $parking->id) }}"
                                       class="btn btn-info btn-sm">
                                        Voir les places
                                    </a>

                                    <form action="{{ route('admin.parkings.destroy', $parking->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Supprimer ce parking ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    Aucun parking trouvé.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection