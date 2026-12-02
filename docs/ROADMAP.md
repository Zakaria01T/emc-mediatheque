# Suivi des phases — 2 décembre 2026

| Phase | Livré dans le dépôt | Vérification |
|---|---|---|
| 00. Dépôt + architecture | Oui | Symfony/Composer en CI |
| 01. Modèle + migrations + fixtures | Oui | Validation Doctrine et chargement fixtures en CI |
| 02. EasyAdmin et CRUD | Oui | Vérification HTTP authentifiée en CI |
| 03. Règles métier | Oui | Tests intégration |
| 04. Tests | Oui | PHPUnit en CI |
| 05. Rôles | Oui | Tests de contrôle d'accès |
| 06. Frontend + statistiques | Oui | Tests des routes et des pages |
| 07. Open Library | Oui | Tests avec HTTP simulé |
| 08. Docker | Oui | Construction image dans CI |
| 09. Note conceptuelle, traces IA, soumission | Note et archive créées hors dépôt | Envoi final par le candidat |

Statut de cette révision : lire les résultats GitHub Actions du dernier commit, ne pas déduire la réussite des tests uniquement de la présence des fichiers.

Limites : les tests de concurrence réelle, la validation fonctionnelle complète des 3 profils et l'installation sur une machine entièrement indépendante restent souhaitables.
