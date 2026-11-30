# Matrice des permissions du membre 2

Les capacités ci-dessous sont appliquées par `can:` dans les routes. Leur définition et leur attribution aux rôles appartiennent à `afree_base`.

| Espace | Action | Permission | Garde |
|---|---|---|---|
| Web | Consulter le profil | `org.profil.lire` | `auth` + `can:` |
| Web | Modifier le profil | `org.profil.modifier` | `auth` + `can:` |
| Web | Gérer les départements | `org.departement.gerer` | `auth` + `can:` |
| Web | Gérer les sites | `org.site.gerer` | `auth` + `can:` |
| Web | Lire l'annuaire et les invitations | `org.utilisateur.lire` | `auth` + `can:` |
| Web | Inviter un utilisateur | `org.utilisateur.creer` | `auth` + `can:` |
| Web | Modifier un utilisateur ou son rôle | `org.utilisateur.modifier`, `org.role.attribuer` | `auth` + `can:` |
| Web | Désactiver un utilisateur | `org.utilisateur.desactiver` | `auth` + `can:` |
| API | Lire/modifier le profil | `org.profil.lire`, `org.profil.modifier` | `auth:sanctum` + `can:` |
| API | Gérer départements et sites | `org.departement.gerer`, `org.site.gerer` | `auth:sanctum` + `can:` |
| API | Lire l'annuaire / créer une invitation | `org.utilisateur.lire`, `org.utilisateur.creer` | `auth:sanctum` + `can:` |

Le jeton prouve l'identité de l'appelant ; il ne donne pas à lui seul le droit d'exécuter une action. `can:` vérifie ce droit séparément.
