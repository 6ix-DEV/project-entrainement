<!-- 1-2)----Apres les données en base rajouter manuellement, Création de la vue blade Principal-->

                    <!DOCTYPE html>
                <html lang="en">
            <head>
        <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Project</title>
            </head>

            <body>

        <h4>Project Entrainement</h4>
<p>Ici un project brouillons pour l'entrainement</p>

<p>Liste des Projects:</p>

@foreach ($projects as $project)
<li>{{ $project->id }} - {{ $project->titre }} - {{ $project->objectif }}</li>

@endforeach

<h4>- - Fourmulaire d'ajout de projet - - </h4>
<form action="/index" method="POST">
    @csrf
    <label for="titre">Titre :</label>
    <input type="text" id="titre" name="titre" required><br><br>

    <label for="objectif">Objectif :</label>
    <input type="text" id="objectif" name="objectif" required><br><br>

    <input type="submit" value="Envoyer">
</form>
            </body>
                </html>
