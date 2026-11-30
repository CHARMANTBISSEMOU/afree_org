@extends('org::layouts.module')
@section('titre', 'Actions sur un utilisateur')
@section('contenu')
<h1>Gérer le compte de {{ $utilisateur->nom }}</h1>
<p>{{ $utilisateur->adresseCourriel }} — {{ $utilisateur->actif ? 'Actif' : 'Désactivé' }}</p>
@if ($utilisateur->actif)
<form method="post" action="{{ route('organisation.utilisateurs.desactiver', $utilisateur->id) }}" onsubmit="return confirm('Désactiver ce compte ?')">@csrf @method('PATCH')<button type="submit">Désactiver le compte</button></form>
@else
<form method="post" action="{{ route('organisation.utilisateurs.activer', $utilisateur->id) }}">@csrf @method('PATCH')<button type="submit">Activer le compte</button></form>
@endif
<form method="post" action="{{ route('organisation.utilisateurs.role', $utilisateur->id) }}">@csrf
<label for="role_id">Nouveau rôle</label><select id="role_id" name="role_id" required>@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->nom }}</option>@endforeach</select>
<button type="submit">Attribuer le rôle</button></form>
@endsection
