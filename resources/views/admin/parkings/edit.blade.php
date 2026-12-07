@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Modifier Parking</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.parkings.update', $parking->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $parking->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Adresse</label>
            <input type="text" name="address" class="form-control"
                   value="{{ old('address', $parking->address) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ville</label>
            <input type="text" name="city" class="form-control"
                   value="{{ old('city', $parking->city) }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Latitude</label>
                <input type="number" step="any" name="latitude" class="form-control"
                       value="{{ old('latitude', $parking->latitude) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Longitude</label>
                <input type="number" step="any" name="longitude" class="form-control"
                       value="{{ old('longitude', $parking->longitude) }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Total Places</label>
                <input type="number" name="total_places" class="form-control"
                       value="{{ old('total_places', $parking->total_places) }}" min="1" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Places Disponibles</label>
                <input type="number" name="available_places" class="form-control"
                       value="{{ old('available_places', $parking->available_places) }}" min="0" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Prix / Heure (DH)</label>
                <input type="number" name="price_per_hour" class="form-control"
                       value="{{ old('price_per_hour', $parking->price_per_hour) }}" min="0" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Enregistrer les modifications
        </button>

        <a href="{{ route('admin.parkings.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </form>

</div>

@endsection