<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Modifier Stagiaire</title>
</head>
<body>
    <div>
        <form action="/stagiaires/{{ $stagiaire->id }}" method="post">
            @csrf
            @method('PUT')
            <input type="text" name="nom" value="{{ $stagiaire->nom }}">
            <input type="text" name="prenom" value="{{ $stagiaire->prenom }}">
            <input type="number" name="age" value="{{ $stagiaire->age }}">
            <button>Modifier</button>
        </form>
    </div>
</body>
</html>