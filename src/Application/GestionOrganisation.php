<?php

declare(strict_types=1);

namespace Afree\Organisation\Application;

use Afree\Organisation\Contracts\ContexteOrganisationCourante;
use Afree\Organisation\Contracts\AnnuaireUtilisateurs;
use Afree\Organisation\Contracts\DepartmentQuery;
use Afree\Organisation\Contracts\ProfilOrganisationQuery;
use Afree\Organisation\Contracts\StockageFichierOrganisation;
use Afree\Organisation\DTO\DepartementDisponible;
use Afree\Organisation\DTO\ProfilOrganisationDTO;
use Afree\Organisation\Events\DepartmentCreated;
use Afree\Organisation\Events\OrganizationProfileUpdated;
use Afree\Organisation\Infrastructure\Models\Departement;
use Afree\Organisation\Infrastructure\Models\Equipe;
use Afree\Organisation\Infrastructure\Models\MembreEquipe;
use Afree\Organisation\Infrastructure\Models\ProfilOrganisation;
use Afree\Organisation\Infrastructure\Models\Site;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class GestionOrganisation implements DepartmentQuery, ProfilOrganisationQuery
{
    public function __construct(
        private readonly ContexteOrganisationCourante $contexte,
        private readonly StockageFichierOrganisation $fichiers,
        private readonly AnnuaireUtilisateurs $annuaire,
    ) {}

    public function lireProfil(): ProfilOrganisationDTO
    {
        $profil = ProfilOrganisation::query()->where('organization_id', $this->contexte->identifiant())->first();
        return new ProfilOrganisationDTO($profil?->id, $profil?->raison_sociale ?? '', $profil?->numero_identification, $profil?->adresse, $profil?->devise ?? 'XAF', $profil?->fichier_logo_id ? $this->fichiers->url($profil->fichier_logo_id) : null);
    }

    public function lire(): ProfilOrganisationDTO { return $this->lireProfil(); }

    public function enregistrerProfil(array $donnees, ?\Illuminate\Http\UploadedFile $logo = null): ProfilOrganisationDTO
    {
        $organisationId = $this->contexte->identifiant();
        $identifiantFichier = $logo ? $this->fichiers->stockerLogo($logo) : null;
        DB::transaction(function () use ($donnees, $organisationId, $identifiantFichier): void {
            $profil = ProfilOrganisation::query()->firstOrNew(['organization_id' => $organisationId]);
            $profil->fill(['raison_sociale' => $donnees['raison_sociale'], 'numero_identification' => $donnees['numero_identification'] ?? null, 'adresse' => $donnees['adresse'] ?? null, 'devise' => $donnees['devise']]);
            if ($identifiantFichier !== null) $profil->fichier_logo_id = $identifiantFichier;
            if (!$profil->exists) $profil->id = (string) Str::uuid();
            $profil->save();
        });
        DB::afterCommit(fn () => event(new OrganizationProfileUpdated($organisationId)));
        return $this->lireProfil();
    }

    /** @return list<DepartementDisponible> */
    public function listerDepartements(): array
    {
        return Departement::query()->where('organization_id', $this->contexte->identifiant())->orderBy('nom')->get(['id', 'nom'])->map(fn ($d) => new DepartementDisponible($d->id, $d->nom))->all();
    }

    public function pourOrganisationCourante(): array { return $this->listerDepartements(); }

    public function ajouterDepartement(string $nom): Departement
    {
        $nom = trim($nom);
        if ($nom === '') throw ValidationException::withMessages(['nom' => 'Le nom du département est obligatoire.']);
        $org = $this->contexte->identifiant();
        $departement = DB::transaction(function () use ($nom, $org): Departement {
            if (Departement::query()->where('organization_id', $org)->where('nom', $nom)->exists()) throw ValidationException::withMessages(['nom' => 'Ce département existe déjà.']);
            return Departement::query()->create(['id' => (string) Str::uuid(), 'organization_id' => $org, 'nom' => $nom]);
        });
        DB::afterCommit(fn () => event(new DepartmentCreated($departement->id, $org)));
        return $departement;
    }

    public function supprimerDepartement(string $id): void
    {
        $org = $this->contexte->identifiant();
        DB::transaction(function () use ($id, $org): void {
            $departement = Departement::query()->where('organization_id', $org)->whereKey($id)->firstOrFail();
            if ($this->annuaire->departementUtilise($org, $id)) throw ValidationException::withMessages(['departement' => 'Ce département est utilisé par des membres et ne peut pas être supprimé.']);
            $departement->delete();
        });
    }

    public function listerSites(): mixed { return Site::query()->where('organization_id', $this->contexte->identifiant())->orderBy('nom')->get(); }
    public function enregistrerSite(?string $id, array $donnees): Site
    {
        $org = $this->contexte->identifiant();
        $site = DB::transaction(function () use ($id, $donnees, $org): Site {
            $site = $id ? Site::query()->where('organization_id', $org)->whereKey($id)->firstOrFail() : new Site(['id' => (string) Str::uuid(), 'organization_id' => $org]);
            if (Site::query()->where('organization_id', $org)->where('nom', $donnees['nom'])->when($id, fn ($q) => $q->where('id', '<>', $id))->exists()) throw ValidationException::withMessages(['nom' => 'Ce site existe déjà dans votre organisation.']);
            $site->fill(['nom' => $donnees['nom'], 'adresse' => $donnees['adresse'] ?? null, 'actif' => $donnees['actif'] ?? true])->save();
            return $site;
        });
        return $site;
    }

    public function supprimerSite(string $id): void { Site::query()->where('organization_id', $this->contexte->identifiant())->whereKey($id)->firstOrFail()->delete(); }
    public function changerEtatSite(string $id, bool $actif): Site { $site = Site::query()->where('organization_id', $this->contexte->identifiant())->whereKey($id)->firstOrFail(); $site->actif = $actif; $site->save(); return $site; }

    public function listerEquipes(): mixed { return Equipe::query()->where('organization_id', $this->contexte->identifiant())->with('membres')->withCount('membres')->orderBy('nom')->get(); }
    public function creerEquipe(string $nom): Equipe
    {
        $org = $this->contexte->identifiant(); $nom = trim($nom);
        if ($nom === '') throw ValidationException::withMessages(['nom' => 'Le nom de l’équipe est obligatoire.']);
        if (Equipe::query()->where('organization_id', $org)->where('nom', $nom)->exists()) throw ValidationException::withMessages(['nom' => 'Cette équipe existe déjà.']);
        return Equipe::query()->create(['id' => (string) Str::uuid(), 'organization_id' => $org, 'nom' => $nom]);
    }
    public function membresEquipe(string $equipeId): mixed
    {
        $org = $this->contexte->identifiant();
        Equipe::query()->where('organization_id', $org)->whereKey($equipeId)->firstOrFail();
        return MembreEquipe::query()->where('organization_id', $org)->where('equipe_id', $equipeId)->get();
    }
    public function ajouterMembreEquipe(string $equipeId, string $utilisateurId): void
    {
        $org = $this->contexte->identifiant();
        Equipe::query()->where('organization_id', $org)->whereKey($equipeId)->firstOrFail();
        if (!$this->annuaire->appartientAOrganisation($org, $utilisateurId)) throw ValidationException::withMessages(['utilisateur' => 'Cet utilisateur ne fait pas partie de l’organisation courante.']);
        MembreEquipe::query()->firstOrCreate(['organization_id' => $org, 'equipe_id' => $equipeId, 'utilisateur_id' => $utilisateurId], ['id' => (string) Str::uuid()]);
    }
    public function retirerMembreEquipe(string $equipeId, string $utilisateurId): void
    {
        MembreEquipe::query()->where('organization_id', $this->contexte->identifiant())->where('equipe_id', $equipeId)->where('utilisateur_id', $utilisateurId)->delete();
    }

    public function supprimerEquipe(string $id): void
    {
        Equipe::query()->where('organization_id', $this->contexte->identifiant())->whereKey($id)->firstOrFail()->delete();
    }
}
