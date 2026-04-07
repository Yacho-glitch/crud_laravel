<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste modules</title>
</head>
<body>
    <div>
        <div>
            <h3>Liste des inscriptions</h3>
            <a href="/inscriptions/create">Nouvelle inscription</a>
        </div>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Stagiaire</th>
                <th>Module</th>
                <th>Date d'inscription</th>
            </tr>
            @foreach($inscriptions as $ins)
            <tr>
                <td>{{ $ins->id }}</td>
                <td>{{ $ins->stagiaire->prenom }} {{ $ins->stagiaire->nom }}</td>
                <td>{{ $ins->module->nomModule }}</td>
                <td>{{ $ins->dateInscription }}</td>
            </tr>
            @endforeach
        </table>

        <a href="/stagiaires">Voir les stagiaires</a>
        <a href="/modules">Voir les modules</a>
    </div>
</body>
</html>