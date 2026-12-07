@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Modifier une place</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.places.update', $place->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Numéro de place</label>
            <input type="text"
                   name="place_number"
                   class="form-control"
                   value="{{ old('place_number', $place->place_number) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Statut</label>
            <select name="status" class="form-select" required>
                <option value="available" {{ $place->status == 'available' ? 'selected' : '' }}>
                    Available
                </option>
                <option value="reserved" {{ $place->status == 'reserved' ? 'selected' : '' }}>
                    Reserved
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="{{ route('admin.places.index', $place->parking_id) }}"
           class="btn btn-secondary">
            Annuler
        </a>
    </form>

</div>

@endsection