@extends('layouts.app')

@section('title', 'Liste des formateurs')

@section('content')
    <h1>Liste des formateurs</h1>
    <a href="{{ route('formateurs.create') }}" class="btn btn-success mb-3">Ajouter un formateur</a>

    @if ($formateurs->isEmpty())
        <div class="alert alert-info">Aucun formateur trouvé.</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($formateurs as $formateur)
                    <tr>
                        <td>{{ $formateur->id }}</td>
                        <td>{{ $formateur->nom }}</td>
                        <td>{{ $formateur->prenom }}</td>
                        <td>{{ $formateur->email }}</td>
                        <td>
                            <a href="{{ route('formateurs.show', $formateur->id) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('formateurs.edit', $formateur->id) }}"
                                class="btn btn-primary btn-sm">Modifier</a>
                            <form action="{{ route('formateurs.destroy', $formateur->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Supprimer ce formateur ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $formateurs->links() }}
    @endif
@endsection
