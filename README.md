# Module 1 — Organisation et utilisateurs

`afree_org` est le module Afree-ERP qui gère le profil d'une organisation, ses sites et départements, l'annuaire des utilisateurs et les invitations. Le cahier des charges réserve l'authentification, les mots de passe, les rôles et les permissions au paquet commun `afree_base`.

## Structure

- `src/Application/` : cas d'usage et règles de l'organisation courante.
- `src/Contracts/` : contrats d'annuaire, d'identité et objets de transfert.
- `src/Http/` : contrôleurs web/API et validation des entrées.
- `src/Infrastructure/` : modèles `org_*` et adaptateurs vers `afree_base`.
- `routes/` : routes web/API avec authentification et contrôle de permission.
- `migrations/` : création du schéma du module.
- `resources/views/` : profil, sites, départements, utilisateurs et invitations.
- `docs/openapi.yaml` : contrat des points d'entrée API.

## Schéma

Le module crée six tables préfixées `org_`. Le champ `organization_id` conserve son nom technique, imposé par l'architecture du socle, et isole les données de chaque organisation. La migration ne supprime pas les anciennes tables de la base de départ.

## Installation dans Afree-ERP

Le paquet exige PHP 8.3 ou plus et `afree/base` version `^1.0`. Il est conçu pour être intégré dans le monorepo Afree-ERP, où le chargeur de modules fournit `afree_base`, les routes, les migrations et les permissions. Les adaptateurs de ce module supposent les services d'identité, RBAC et notification du socle ; leurs signatures doivent être confirmées lors de l'intégration.

Une application hôte locale distincte sert à visualiser les pages lorsque le monorepo et le paquet `afree_base` ne sont pas disponibles. Son simulateur d'identité n'est pas une implémentation de production et ne fait pas partie de ce paquet.

## Contribution profil, sites, départements et équipes

Le fragment web `routes/web_membre5.php` et le fragment API `routes/api_membre5.php` sont chargés une seule fois par les agrégateurs du monorepo. Chaque action privée applique `auth` ou `auth:sanctum` et la permission déclarée au manifeste. Les opérations utilisent `organization_id` fourni par `ContexteOrganisationCourante`, jamais une valeur envoyée par le client.

L'application hôte doit lier les contrats `ContexteOrganisationCourante`, `StockageFichierOrganisation` et `AnnuaireUtilisateurs` aux adaptateurs publiés par `afree_base`. L'annuaire vérifie l'existence et l'appartenance des utilisateurs et indique si un département est utilisé; le module ne lit aucune table du socle. Le stockage de logo utilise le service de fichiers du socle et retourne l'URL autorisée pour l'affichage. Les événements `DepartmentCreated` et `OrganizationProfileUpdated` sont émis après validation de la transaction.

Les vues s'étendent à `afree_org::layouts.module`, qui est fourni par le membre 1 lors de l'assemblage. Les paramètres généraux et la génération des séquences restent fournis par `SettingsService` et `SequenceGenerator` du socle; aucun stockage local parallèle n'est créé.
