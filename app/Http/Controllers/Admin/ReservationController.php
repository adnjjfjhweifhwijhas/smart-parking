<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Parking;
use App\Models\ParkingPlace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\UserController;

class ReservationController extends Controller
{
    // Afficher toutes les réservations
    public function index()
    {
        $reservations = Reservation::with([
            'user',
            'parking',
            'parkingPlace'
        ])->latest()->paginate(10);

        return view('admin.reservations.index', compact('reservations'));
    }

    // Modifier le statut d'une réservation
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        DB::transaction(function () use ($validated, $id) {

            $reservation = Reservation::lockForUpdate()
                ->findOrFail($id);

            $place = ParkingPlace::lockForUpdate()
                ->findOrFail($reservation->parking_place_id);

            // Vérifier les conflits de réservation
            if ($validated['status'] === 'confirmed') {

                $conflict = Reservation::where(
                    'parking_place_id',
                    $place->id
                )
                    ->where('id', '!=', $reservation->id)
                    ->where('status', 'confirmed')
                    ->where('start_time', '<', $reservation->end_time)
                    ->where('end_time', '>', $reservation->start_time)
                    ->exists();

                if ($conflict) {
                    throw ValidationException::withMessages([
                        'status' => 'Cette place possède déjà une réservation confirmée pendant cette période.',
                    ]);
                }
            }

            // Modifier le statut de la réservation
            $reservation->update([
                'status' => $validated['status'],
            ]);

            // Recalculer les places disponibles actuellement
            $currentTime = now();

            $total = ParkingPlace::where(
                'parking_id',
                $place->parking_id
            )->count();

            $available = ParkingPlace::where(
                'parking_id',
                $place->parking_id
            )
                ->where('status', '!=', 'occupied')
                ->whereDoesntHave('reservations', function ($query) use ($currentTime) {
                    $query->where('status', 'confirmed')
                        ->where('start_time', '<=', $currentTime)
                        ->where('end_time', '>', $currentTime);
                })
                ->count();

            // Mettre à jour le parking
            Parking::where('id', $place->parking_id)->update([
                'total_places' => $total,
                'available_places' => $available,
            ]);
        });

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Statut modifié avec succès !');
    }
}