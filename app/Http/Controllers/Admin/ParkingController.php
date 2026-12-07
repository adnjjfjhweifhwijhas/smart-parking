<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parking;
use App\Http\Controllers\UserController;
class ParkingController extends Controller
{
    public function create(){
        return view("admin.parkings.create");
    }

    public function store(Request $request){
        $validated =$request->validate([
            "name"=> "required|string|max:255",
            "address"=>"required|string|max:255",
            "city"=>"required|string",
            "latitude"=> "required|numeric",
            "longitude"=> "required|numeric",
            "total_places"=> "required|integer|min:1",
            "available_places"=> "required|integer|min:0",
            "price_per_hour"=> "required|integer|min:0",

        ]);

         Parking::create($validated);
         return redirect()->route("admin.parkings.create")->with("success","Parking ajoute avec succes");
    }
    public function index(){
        $parkings=Parking::all();
        return view("admin.parkings.index",compact("parkings"));

    }
    public function edit($id){
        $parking = Parking::findOrFail($id);
        return view("admin.parkings.edit",compact("parking"));

    }
    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'city' => 'required|string',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'total_places' => 'required|integer|min:1',
        'available_places' => 'required|integer|min:0',
        'price_per_hour' => 'required|integer|min:0',
    ]);

    $parking = Parking::findOrFail($id);
    $parking->update($validated);

    return redirect()->route('admin.parkings.index')
        ->with('success', 'Parking modifié avec succès');
}
    public function destroy($id){
        $parking= Parking::findOrFail($id);
        $parking->delete();
        return redirect()->route("admin.parkings.index")->with( "success", "parking suppreme avec success");
        
    }
}
