<?php
namespace App\Http\Controllers;

                                                    use App\Models\Project;
                                                    use Illuminate\Http\Request;


    class ProjectController extends Controller
{
    /*
     * 1-3) Methode Pour Affiche La Liste Des Project.
     */
    public function index()
    {
        $projects = Project::ALL();
        return view ('project', compact('projects'));
    }

    /*
     * Methode Pour afficher le formulaire de CREATION.
     */
    public function create()
    {
        $projects = [
        'titre',
        'objectif',

    ];
        return view('project', compact('project'));
    }

    /*
     * Méthode Public Store Pour enregistrer les données (Request $request).
     */
    public function store(Request $request)
    {
        //Sauvegarde du nouveau Projet.
        $validated = $request->validate([

            //Données a valider. Ne pas oublier de bien "typer" les données
            'titre'=>'required|string|max:111',
            'objectif'=>'required|string|max:111',
        ]);

        //Une fois les données validées, on les utilise pour créer un nouveau projet dans la base de données.
        Project::create($validated);

        //Enfin, on redirige l'utilisateur vers la route 'project.index' (probablement la liste des projets) avec un message de succès.
        return redirect()->route('project.index')
            ->with('success', 'Projet créé avec succès!');

    }

    /*
     * Methode pour Afficher une Ressource Spécifique.
     */
    public function show(string $id)
    {
        //Vue du formulaire mise a jour.
        return view('project', compact('project'));
    }

    /**
     *  Methode Afficher le Formulaire d'édition.
     */
    public function edit(string $id)
    {
        //Retourne la vue du Formulaire d'Edition.
        return view('FormulaireEdit',  compact('FormulaireEdit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
