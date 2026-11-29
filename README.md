# Module 1 — Organisation et utilisateurs

Ce dépôt contient uniquement le module `afree_org`. Dans le monorepo Afree-ERP, il sera placé dans `modules/afree_org/`.

## Rôle du module

Le module administre le profil de l'organisation, ses sites, ses départements, ses équipes et les invitations d'utilisateurs. Les comptes de connexion, les mots de passe, les rôles et les permissions sont fournis par `afree_base` ; ce module ne crée pas de moteur d'authentification parallèle.

## Tables du module

Toutes les tables utilisent des identifiants UUID et sont isolées par `organization_id`, le nom technique imposé par le socle. Les identifiants du socle sont des références logiques ; aucune clé étrangère SQL ne traverse une frontière de module.

- `org_profils` : raison sociale, numéro d'identification, adresse, devise et identifiant de fichier du logo.
- `org_sites` : nom, adresse et état actif du site.
- `org_departements` : nom du département, unique par organisation.
- `org_equipes` : nom de l'équipe, unique par organisation.
- `org_membres_equipes` : rattachement d'un utilisateur à une équipe.
- `org_invitations` : adresse courriel, empreinte du jeton, auteur et dates d'expiration, d'acceptation et d'annulation.

Les tables anciennes (`entreprise`, `departements`, `roles`, `utilisateurs`) sont conservées dans la base locale de départ ; elles ne font pas partie du schéma final du module.

## Structure du module

```text
afree_org/
├── module.json
├── composer.json
├── README.md
├── CHANGELOG.md
├── src/
│   ├── FournisseurServices.php
│   ├── Contracts/
│   │   ├── Dto/
│   │   ├── Events/
│   │   └── Services/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Application/
│   ├── Domain/
│   ├── Infrastructure/
│   │   ├── Models/
│   │   └── Repositories/
│   ├── Listeners/
│   ├── Console/
│   └── Security/
├── config/
├── routes/
├── migrations/
├── database/
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── views/
│   └── lang/
│       ├── fr/
│       └── en/
├── docs/openapi.yaml
└── tests/
    ├── Unit/
    ├── Feature/
    ├── Integration/
    └── Contract/
```

## Environnement local

Développement sur WAMP avec MySQL 9.1.0. Les migrations évitent les fonctions propres à une seule version afin de faciliter l'intégration. La base locale contient aussi les tables historiques du guide ; les nouvelles tables `org_*` sont créées par la migration du module.