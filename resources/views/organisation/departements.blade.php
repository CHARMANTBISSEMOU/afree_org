@extends('afree_org::layouts.module')

@section('content')
<h1>Départements</h1>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
<ul>@forelse ($departements as $departement)<li>{{ $departement->nom }} <form method="post" action="{{ route('organisation.departements.supprimer', $departement->id) }}" onsubmit="return confirm('Supprimer ce département ?')">@csrf @method('DELETE')<button type="submit">Supprimer</button></form></li>@empty<li>Aucun département.</li>@endforelse</ul>
<form method="post" action="{{ route('organisation.departements.creer') }}">@csrf<label>Nom <input name="nom" maxlength="100" required value="{{ old('nom') }}"></label>@error('nom')<p>{{ $message }}</p>@enderror<button type="submit">Ajouter</button></form>
@endsection
