@extends('layouts.admin')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="bi bi-plus-circle"></i>
                        Ajouter une place
                    </h4>
                </div>

                <div class="card-body p-4">

                    <div class="alert alert-info">
                        <strong>Parking :</strong>
                        {{ $parking->name }}
                    </div>

                    <form action="{{ route('admin.places.store', $parking->id) }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">
                            <label for="place_number" class="form-label fw-bold">
                                Numéro de place
                            </label>

                            <input
                                type="text"
                                name="place_number"
                                id="place_number"
                                class="form-control @error('place_number') is-invalid @enderror"
                                placeholder="Exemple : A01"
                                value="{{ old('place_number') }}"
                                required
                            >

                            @error('place_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="form-text">
                                Entrez le numéro de la place de parking.
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">

                            <a href="{{ route('admin.places.index', $parking->id) }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i>
                                Retour
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Ajouter
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection