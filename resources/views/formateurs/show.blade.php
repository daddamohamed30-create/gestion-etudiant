@extends('layouts.app')

@section('title', 'Détails du formateur')

@section('content')
    <h1>Détails du formateur</h1>

    <p><strong>ID :</strong> {{ $formateur->id }}</p>
    <p><strong>Nom :</strong> {{ $formateur->nom }}</p>
    <p><strong>Prénom :</strong> {{ $formateur->prenom }}</p>
    <p><strong>Email :</strong> {{ $formateur->email }}</p>

    <a href="{{ route('formateurs.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('formateurs.edit', $formateur->id) }}" class="btn btn-primary">Modifier</a>
@endsection
