@extends('afree_org::layouts.module')

@section('content')
<h1>Profil de l’organisation</h1>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($profil->logoUrl)<img src="{{ $profil->logoUrl }}" alt="Logo de l’organisation" style="max-width: 180px">@endif
@unless ($modifiable)<dl><dt>Raison sociale</dt><dd>{{ $profil->raisonSociale }}</dd><dt>Numéro d’identification</dt><dd>{{ $profil->numeroIdentification }}</dd><dt>Adresse</dt><dd>{{ $profil->adresse }}</dd><dt>Devise</dt><dd>{{ $profil->devise }}</dd></dl>@endunless
@if ($modifiable)<form method="post" action="{{ route('organisation.profil.modifier') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <label>Raison sociale <input name="raison_sociale" maxlength="150" required value="{{ old('raison_sociale', $profil->raisonSociale) }}"></label>@error('raison_sociale')<p>{{ $message }}</p>@enderror
    <label>Numéro d’identification <input name="numero_identification" maxlength="50" value="{{ old('numero_identification', $profil->numeroIdentification) }}"></label>
    <label>Adresse <input name="adresse" maxlength="255" value="{{ old('adresse', $profil->adresse) }}"></label>
    <label>Devise <select name="devise">@foreach (['XAF','EUR','USD'] as $devise)<option @selected(old('devise', $profil->devise) === $devise)>{{ $devise }}</option>@endforeach</select></label>
    <label>Logo JPG ou PNG (2 Mo maximum) <input type="file" name="logo" accept="image/jpeg,image/png"></label>@error('logo')<p>{{ $message }}</p>@enderror
    <button type="submit">Enregistrer</button>
</form>
@endif
@endsection
