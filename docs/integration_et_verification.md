# Intégration et vérification des accès

## Flux web

1. Le middleware `auth` redirige une personne non connectée vers la connexion du socle.
2. Le middleware `can:<permission>` refuse l'action si le compte n'a pas le droit déclaré par `afree_base`.
3. Les contrôleurs prennent l'organisation courante depuis le contexte de requête ; ils ne doivent pas accepter un `organization_id` arbitraire fourni par le navigateur.

## Flux API

1. `auth:sanctum` valide le jeton et retrouve le compte.
2. `can:<permission>` vérifie le droit demandé pour l'action.
3. Le même contexte d'organisation est requis avant l'accès aux données.

## À vérifier dans le monorepo

- Les gardes `auth` et `auth:sanctum` sont enregistrés par le socle.
- Chaque permission de `module.json` est connue d'`afree_base` et attribuée aux rôles appropriés.
- Les jetons Sanctum sont activés sur le modèle utilisateur du socle.
- Les préfixes `org` et `api/v1/org` ne sont ajoutés qu'une seule fois par le chargeur de modules.
- Un utilisateur anonyme est refusé ; un compte connecté sans permission reçoit un refus ; un compte autorisé voit la page ou la réponse.
- Le changement de rôle vérifie aussi que l'acteur peut gérer les rôles et qu'il ne supprime pas le dernier administrateur actif.

## Limite de la démonstration locale

`demonstration_locale/` remplace temporairement quelques services du vrai paquet `afree_base`. C'est du code de test d'intégration visuelle uniquement. Il utilise une table et un compte de démonstration locaux ; ne pas le publier avec `afree_org` et ne pas le déployer.

## Acceptation publique des invitations

Les pages qui acceptent une invitation sont accessibles sans session afin que le destinataire puisse créer son compte. Le jeton à usage limité et sa date d'expiration servent de preuve. Cette exception ne donne accès à aucune autre page du module.
