<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingPlace;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
class ParkingPlaceController extends Controller
{
    // Afficher les places
    public function index($parkingId)
{
    $currentTime = now();

    $parking = Parking::with([
        'places.reservations' => function ($query) use ($currentTime) {
            $query->where('status', 'confirmed')
                ->where('start_time', '<=', $currentTime)
                ->where('end_time', '>', $currentTime);
        }
    ])->findOrFail($parkingId);

    $places = $parking->places;

    return view('admin.places.index', compact('parking', 'places'));
}

    // Formulaire d'ajout
    public function create($parkingId)
    {
        $parking = Parking::findOrFail($parkingId);

        return view('admin.places.create', compact('parking'));
    }

    // Ajouter une place
   public function store(Request $request, $parkingId)
{
    $parking = Parking::findOrFail($parkingId);

    $validated = $request->validate([
        'place_number' => 'required|string|max:255',
    ]);

    $parking->places()->create([
        'place_number' => $validated['place_number'],
        'status' => 'available',
    ]);

    $this->syncParkingCounts($parkingId);

    return redirect()
        ->route('admin.places.index', $parkingId)
        ->with('success', 'Place ajoutée avec succès !');
}

    // Modifier une place
    public function edit($id)
    {
        $place = ParkingPlace::findOrFail($id);

        return view('admin.places.edit', compact('place'));
    }

    // Enregistrer les modifications
 public function update(Request $request, $id)
{
    $validated = $request->validate([
        'place_number' => 'required|string|max:255',
        'status' => 'required|in:available,reserved,occupied',
    ]);

    $place = ParkingPlace::findOrFail($id);

    $parkingId = $place->parking_id;

    $place->update($validated);

    $this->syncParkingCounts($parkingId);

    return redirect()
        ->route('admin.places.index', $parkingId)
        ->with('success', 'Place modifiée avec succès !');
}
 public function destroy($id)
{
    $place = ParkingPlace::findOrFail($id);

    $parkingId = $place->parking_id;

    $place->delete();

    $this->syncParkingCounts($parkingId);

    return redirect()
        ->route('admin.places.index', $parkingId)
        ->with('success', 'Place supprimée avec succès !');
}
private function syncParkingCounts($parkingId)
{
    $parking = Parking::findOrFail($parkingId);

    // Nombre total des places
    $total = $parking->places()->count();

    // Nombre des places disponibles
    $available = $parking->places()
        ->where('status', 'available')
        ->count();

    // Mise à jour automatique
    $parking->update([
        'total_places' => $total,
        'available_places' => $available,
    ]);
}
}