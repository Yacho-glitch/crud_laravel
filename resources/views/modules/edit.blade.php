<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>modifier module</title>
</head>
<body>
    <form action="/modules/{{ $module->id }}" method="post">
        @csrf
        @method('PUT')

        <label>Nom du module:</label>
        <input type="text" name="nomModule" value="{{ $module->nomModule }}">

        <label>duree</label>
        <input type="number" name="duree" value="{{ $module->duree }}">

        <button>Modifier</button>
    </form>

    <a href="/modules">Retour a la liste</a>
</body>
</html>