@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Gestion des réservations</h2>
            <p class="text-secondary mb-0">
                Liste de toutes les réservations.
            </p>
        </div>

        <span class="badge bg-primary p-2 fs-6">
            Total : {{ $reservations->total() }}
        </span>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Erreur :</strong>

            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Reservations Table --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Utilisateur</th>
                            <th>Parking</th>
                            <th>Place</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reservations as $reservation)

                            <tr>

                                {{-- ID --}}
                                <td>
                                    #{{ $reservation->id }}
                                </td>

                                {{-- User --}}
                                <td>
                                    {{ $reservation->user->name ?? 'Utilisateur supprimé' }}
                                </td>

                                {{-- Parking --}}
                                <td>
                                    {{ $reservation->parking->name ?? 'Parking supprimé' }}
                                </td>

                                {{-- Place --}}
                                <td>
                                    {{ $reservation->parkingPlace->place_number ?? '-' }}
                                </td>

                                {{-- Start Date --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($reservation->start_time)->format('d/m/Y H:i') }}
                                </td>

                                {{-- End Date --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($reservation->end_time)->format('d/m/Y H:i') }}
                                </td>

                                {{-- Price --}}
                                <td class="fw-bold">
                                    {{ number_format($reservation->total_price, 2) }} DH
                                </td>

                                {{-- Status --}}
                                <td>

                                    @if($reservation->status == 'pending')

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @elseif($reservation->status == 'confirmed')

                                        <span class="badge bg-success">
                                            Confirmed
                                        </span>

                                    @elseif($reservation->status == 'cancelled')

                                        <span class="badge bg-danger">
                                            Cancelled
                                        </span>

                                    @elseif($reservation->status == 'completed')

                                        <span class="badge bg-primary">
                                            Completed
                                        </span>

                                    @endif

                                </td>

                                {{-- Action --}}
                                <td style="min-width: 210px;">

                                    <form
                                        action="{{ route('admin.reservations.updateStatus', $reservation->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="d-flex gap-2">

                                            <select
                                                name="status"
                                                class="form-select form-select-sm">

                                                <option value="pending"
                                                    {{ $reservation->status == 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>

                                                <option value="confirmed"
                                                    {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>
                                                    Confirmed
                                                </option>

                                                <option value="cancelled"
                                                    {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>
                                                    Cancelled
                                                </option>

                                                <option value="completed"
                                                    {{ $reservation->status == 'completed' ? 'selected' : '' }}>
                                                    Completed
                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-primary btn-sm">

                                                Modifier

                                            </button>

                                        </div>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center text-secondary py-5">

                                    <h5>Aucune réservation trouvée.</h5>

                                    <p class="mb-0">
                                        Les réservations apparaîtront ici.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $reservations->links() }}
            </div>

        </div>
    </div>

</div>

@endsection