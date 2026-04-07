<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nouveau inscription</title>
</head>
<body>
    <form action="/inscriptions" method="post">
        @csrf     
        <label>Stagiaire:</label>
        <select name="stagiaire_id">
            <option value="">-- Choisir un stagiaire --</option>
            @foreach($stagiaires as $stg)
            <option value="{{ $stg->id }}">
                {{ $stg->nom }} {{ $stg->prenom }}
            </option>
            @endforeach
        </select>
        <br><br>

        <label for="">Module:</label>
        <select name="module_id">
            <option value="">-- Choisir un module --</option>
            @foreach($modules as $md)
            <option value="{{ $md->id }}">
                {{ $md->nomModule }}
            </option>
        @endforeach
        </select>

        <label>Date d'inscription:</label>
        <input type="date" name="dateInscription" value="{{ date('Y-m-d') }}">
        <br><br>

        <button type="submit">Inscrire</button>
    </form>

    <a href="/inscriptions">Retour a la liste</a>
</body>
</html>