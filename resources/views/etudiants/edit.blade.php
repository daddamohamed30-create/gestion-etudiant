@extends('layouts.app')

@section('title', 'Modifier un étudiant')

@section('content')
    <h1>Modifier l’étudiant</h1>

    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary mb-3">Retour</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $etudiant->nom) }}" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $etudiant->prenom) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $etudiant->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Numéro</label>
            <input type="text" id="telephone" name="telephone" class="form-control" value="{{ old('telephone', $etudiant->telephone) }}" required>
        </div>

        <div class="mb-3">
            <label for="formateur_id" class="form-label">Formateur</label>
            <select name="formateur_id" id="formateur_id" class="form-select">
                <option value="">-- Sélectionner un formateur --</option>
                @foreach ($formateurs as $formateur)
                    <option value="{{ $formateur->id }}" {{ old('formateur_id', $etudiant->formateur_id) == $formateur->id ? 'selected' : '' }}>
                        {{ $formateur->nom }} {{ $formateur->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection
