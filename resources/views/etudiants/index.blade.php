@extends('layouts.app')

@section('title', 'Liste des étudiants')

@section('content')
    <h1>Liste des étudiants</h1>
    <a href="{{ route('etudiants.create') }}" class="btn btn-success mb-3">Ajouter un étudiant</a>

    @if ($etudiants->isEmpty())
        <div class="alert alert-info">Aucun étudiant trouvé.</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Formateur</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($etudiants as $etudiant)
                    <tr>
                        <td>{{ $etudiant->id }}</td>
                        <td>{{ $etudiant->nom }}</td>
                        <td>{{ $etudiant->prenom }}</td>
                        <td>{{ $etudiant->email }}</td>
                        <td>{{ $etudiant->telephone ?? 'N/A' }}</td>
                        <td>{{ $etudiant->formateur ? $etudiant->formateur->nom . ' ' . $etudiant->formateur->prenom : 'Aucun' }}</td>
                        <td>
                            <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                            <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet étudiant ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $etudiants->links() }}
    @endif
@endsection
