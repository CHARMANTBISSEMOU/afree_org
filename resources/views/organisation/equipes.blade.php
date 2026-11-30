@extends('afree_org::layouts.module')

@section('content')
<h1>Équipes</h1>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
<ul>@forelse ($equipes as $equipe)<li>{{ $equipe->nom }} ({{ $equipe->membres_count }} membre(s)) <form method="post" action="{{ route('organisation.equipes.supprimer', $equipe->id) }}" onsubmit="return confirm('Supprimer cette équipe et ses affectations ?')">@csrf @method('DELETE')<button>Supprimer</button></form><form method="post" action="{{ route('organisation.equipes.membres.ajouter', $equipe->id) }}">@csrf<label>Identifiant utilisateur <input name="utilisateur_id" required></label><button>Ajouter un membre</button></form>@foreach ($equipe->membres as $membre)<form method="post" action="{{ route('organisation.equipes.membres.retirer', [$equipe->id, $membre->utilisateur_id]) }}">@csrf @method('DELETE')<span>{{ $membre->utilisateur_id }}</span><button>Retirer</button></form>@endforeach</li>@empty<li>Aucune équipe.</li>@endforelse</ul>
<form method="post" action="{{ route('organisation.equipes.creer') }}">@csrf<label>Nom <input name="nom" maxlength="100" required></label><button>Créer</button></form>
@endsection
