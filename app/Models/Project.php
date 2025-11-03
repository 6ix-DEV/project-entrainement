<?php
//1)----Création du model----
//Cela signifie que cette classe est située dans le dossier app/Models.
namespace App\Models;

//Importe la classe Model de Laravel, dont notre classe.
use Illuminate\Database\Eloquent\Model;

//La classe Project étend la classe Model de Laravel, ce qui signifie qu'elle hérite de toutes les fonctionnalités d'Eloquent.
class Project extends Model
{
    //1-1) Cette propriété est un tableau qui contient les noms des colonnes de la table qui peuvent être assignées en masse.
    protected $fillable = [
        'titre',
        'objectif',
        'description',
    ];
}

