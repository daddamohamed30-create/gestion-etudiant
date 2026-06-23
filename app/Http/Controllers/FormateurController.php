<?php
// app/Http/Controllers/FormateurController.php
namespace App\Http\Controllers;

use App\Models\Formateur;
use Illuminate\Http\Request;

class FormateurController extends Controller
{
    public function index()
    {
        $formateurs = Formateur::paginate(10);
        return view('formateurs.index', compact('formateurs'));
    }

    public function create()
    {
        return view('formateurs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:formateurs,email',
        ]);

        Formateur::create($validated);

        return redirect()->route('formateurs.index')->with('success', 'Formateur ajouté avec succès.');
    }

    public function show($id)
    {
        $formateur = Formateur::findOrFail($id);
        return view('formateurs.show', compact('formateur'));
    }

    public function edit($id)
    {
        $formateur = Formateur::findOrFail($id);
        return view('formateurs.edit', compact('formateur'));
    }

    public function update(Request $request, $id)
    {
        $formateur = Formateur::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:formateurs,email,' . $formateur->id,
        ]);

        $formateur->update($validated);
        return redirect()->route('formateurs.index')->with('success', 'Formateur modifié avec succès.');
    }

    public function destroy($id)
    {
        $formateur = Formateur::findOrFail($id);
        $formateur->delete();
        return redirect()->route('formateurs.index')->with('success', 'Formateur supprimé avec succès.');
    }
}
