<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ajouter un module</title>
</head>
<body>
    <div>
        <h4>Ajouter un nouveau module</h1>
        <div>
            <form action="/modules" method="post">
                @csrf 
                <div>
                    <label for="nomModule">Nom du module</label>
                    <input type="text" name="nomModule">
                    <br>
                    <label for="duree">Duree</label>
                    <input type="number" name="duree">
                </div>
                <div>
                    <button type="submit">Ajouter un module</button>
                    <a href="/modules">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>