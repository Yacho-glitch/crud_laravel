<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>modules</title>
</head>
<body>
    <div>
        <h4>liste des modules</h4>
        <a href="/modules/create">Ajouter un module</a>
        <div>
            <table border="1">
                <tr>
                    <th>ID</th>
                    <th>Nom du module</th>
                    <th>Duree</th>
                    <th>Action</th>
                </tr>
                @foreach($modules as $md)
                <tr>
                    <td>{{ $md->id }}</td>
                    <td>{{ $md->nomModule }}</td>
                    <td>{{ $md->duree }}</td>
                    {{-- <td>{{ $md->created_at->format('d/m/y H:i') }}</td> --}}
                    <td>
                        <a href="/modules/{{ $md->id }}/edit">Modifier</a>
                        <form action="/modules/{{ $md->id }}" method="post">
                            @csrf
                            @method('DELETE') 
                            <button>Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        <br>
        <a href="/stagiaires">Voir les stagiaires</a>
        <a href="/inscriptions">Voir les inscriptions</a>
    </div>

</body>
</html>