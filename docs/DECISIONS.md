undefined
## Correctifs de revue
- La colonne SQL de l'état d'exemplaire est `condition_state` (évite le mot-clé `CONDITION`).
- L'ISBN d'édition est unique lorsqu'il est renseigné.
- Les comptes sont créés dans EasyAdmin avec un mot de passe haché, jamais en clair.
- La modification directe des statuts d'exemplaires via le CRUD est interdite ; les services métier contrôlent ces transitions.
- Le verrou pessimiste sur l'adhérent sérialise les emprunts concurrents pour respecter les quotas.
