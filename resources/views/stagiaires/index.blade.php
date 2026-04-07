<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste stagiaires</title>
</head>
<body>
    <div>
        <a href="/stagiaires/create">Ajouter</a>
        <table border="1">
            <tr>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
            @foreach($stagiaires as $s)
            <tr>
                <td>{{ $s->nom }}</td>
                <td>{{ $s->prenom }}</td>
                <td>{{ $s->age }}</td>
                <td>
                    <a href="/stagiaires/{{ $s->id }}/edit">Modifier</a>
                    <form action="/stagiaires/{{ $s->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button>Supprimer</button> 
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>