<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Parking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Ajouter un Parking</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @if(session ("success"))
           <div class="alert alert-success">
            {{ session("success") }}
           </div>
        @endif


    <form method="POST" action="{{ route("admin.parkings.store") }}">
        @csrf
        <div class="mb-3">
            <label>Nom du parking</label>
            <input type="text" class="form-control" name="name">
        </div>

        <div class="mb-3">
            <label>Adresse</label>
            <input type="text" class="form-control" name="address">
        </div>

        <div class="mb-3">
            <label>Ville</label>
            <input type="text" class="form-control" name="city">
        </div>

        <div class="mb-3">
            <label>Latitude</label>
            <input type="text" class="form-control" name="latitude">
        </div>

        <div class="mb-3">
            <label>Longitude</label>
            <input type="text" class="form-control" name="longitude">
        </div>

        <div class="mb-3">
            <label>Nombre total de places</label>
            <input type="number" class="form-control" name="total_places">
        </div>

        <div class="mb-3">
            <label>Places disponibles</label>
            <input type="number" class="form-control" name="available_places">
        </div>
                           
        <div class="mb-3">
            <label>Prix par heure</label>
            <input type="number" class="form-control" name="price_per_hour">
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
       <a href="{{ route("admin.parkings.index") }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i>Parking</a>
    </form>
    
</div>

</body>
</html>