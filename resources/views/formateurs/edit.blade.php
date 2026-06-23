@extends('layouts.app')

@section('title', 'Modifier un formateur')

@section('content')
    <h1>Modifier le formateur</h1>

    <a href="{{ route('formateurs.index') }}" class="btn btn-secondary mb-3">Retour</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('formateurs.update', $formateur->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $formateur->nom) }}" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $formateur->prenom) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $formateur->email) }}" required>
        </div>


        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection
