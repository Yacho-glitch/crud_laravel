<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Creer stagiaire</title>
</head>
<body>
    <div>
        <form action="/stagiaires" method="post">
            @csrf
            <input type="text" name="nom" placeholder="Nom">
            <input type="text" name="prenom" placeholder="Prenom">
            <input type="number" name="age" placeholder="Age">
            <button>Ajouter</button>
        </form>
    </div>
</body>
</html>