# Module 1 — afree_org

Structure du module d’organisation, de gestion des utilisateurs et des départements. Dans le monorepo Afree-ERP, ce module sera placé dans `modules/afree_org/`.

```text
afree_org/
├── module.json
├── composer.json
├── README.md
├── CHANGELOG.md
├── src/
│   ├── OrgServiceProvider.php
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
│   └── org.php
├── routes/
│   ├── api.php
│   └── web.php
├── migrations/
├── database/
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── views/
│   └── lang/
│       ├── fr/
│       └── en/
├── docs/
│   └── openapi.yaml
└── tests/
    ├── Unit/
    ├── Feature/
    ├── Integration/
    └── Contract/
```
