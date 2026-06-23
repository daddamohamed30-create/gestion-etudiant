<?php

// app/Http/Controllers/EtudiantController.php
namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Formateur;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Affiche la liste paginée des étudiants avec leurs formateurs
     */
    public function index()
    {
        $etudiants = Etudiant::with('formateur')->paginate(10);
        return view('etudiants.index', compact('etudiants'));
    }

    /**
     * Affiche le formulaire de création d'un nouvel étudiant
     */
    public function create()
    {
        $formateurs = Formateur::all();
        return view('etudiants.create', compact('formateurs'));
    }

    /**
     * Enregistre un nouvel étudiant dans la base de données
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:etudiants,email',
            'telephone' => 'nullable|string|max:20',
            'formateur_id' => 'nullable|exists:formateurs,id',
        ]);
        Etudiant::create($validated);
        return redirect()->route('etudiants.index')->with('success', 'Étudiant ajouté avec succès.');
    }

    /**
     * Affiche les détails d'un étudiant spécifique
     */
    public function show($id)
    {
        $etudiant = Etudiant::with('formateur')->findOrFail($id);
        return view('etudiants.show', compact('etudiant'));
    }

    /**
     * Affiche le formulaire d'édition d'un étudiant
     */
    public function edit($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $formateurs = Formateur::all();
        return view('etudiants.edit', compact('etudiant', 'formateurs'));
    }

    /**
     * Met à jour les informations d'un étudiant dans la base de données
     */
    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:etudiants,email,' . $etudiant->id,
            'telephone' => 'nullable|string|max:20',
            'formateur_id' => 'nullable|exists:formateurs,id',
        ]);


        $etudiant->update($validated);
        return redirect()->route('etudiants.index')->with('success', 'Étudiant modifié avec succès.');
    }

    /**
     * Supprime un étudiant de la base de données
     */
    public function destroy($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé avec succès.');
    }
}