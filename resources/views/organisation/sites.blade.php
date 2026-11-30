@extends('afree_org::layouts.module')

@section('content')
<h1>Sites</h1>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
<ul>@forelse ($sites as $site)<li>{{ $site->nom }} — {{ $site->adresse }} ({{ $site->actif ? 'Actif' : 'Inactif' }})
<form method="post" action="{{ route('organisation.sites.modifier', $site->id) }}">@csrf @method('PUT')<input name="nom" maxlength="100" required value="{{ $site->nom }}"><input name="adresse" maxlength="255" value="{{ $site->adresse }}"><label><input type="checkbox" name="actif" value="1" @checked($site->actif)>Actif</label><button>Enregistrer</button></form>
<form method="post" action="{{ route('organisation.sites.supprimer', $site->id) }}" onsubmit="return confirm('Supprimer ce site ?')">@csrf @method('DELETE')<button>Supprimer</button></form></li>@empty<li>Aucun site.</li>@endforelse</ul>
<form method="post" action="{{ route('organisation.sites.creer') }}">@csrf<label>Nom <input name="nom" maxlength="100" required></label><label>Adresse <input name="adresse" maxlength="255"></label><button>Ajouter</button></form>
@endsection
