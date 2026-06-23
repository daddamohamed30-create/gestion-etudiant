@extends('layouts.app')

@section('title', 'Détails de l’étudiant')

@section('content')
    <h1>Détails de l’étudiant</h1>

    <p><strong>ID :</strong> {{ $etudiant->id }}</p>
    <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
    <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>
    <p><strong>Email :</strong> {{ $etudiant->email }}</p>
    <p><strong>Téléphone :</strong> {{ $etudiant->telephone ?? 'N/A' }}</p>
    <p><strong>Formateur :</strong> {{ $etudiant->formateur ? $etudiant->formateur->nom . ' ' . $etudiant->formateur->prenom : 'Aucun' }}</p>

    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-primary">Modifier</a>
@endsection
