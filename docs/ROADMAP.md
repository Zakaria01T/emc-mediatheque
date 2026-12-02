# Suivi des phases — audit du 2 décembre 2026

| Niveau officiel | Éléments présents | État après audit |
|---|---|---|
| 1 — Modéliser | 12 entités, migration, EasyAdmin, 300 œuvres et 600 exemplaires, 38 comptes de démonstration | Partiel : ajouter des prêts historiques aux fixtures et vérifier les cinq décisions |
| 2 — Règles | Services de prêt, retour, réservation FIFO, pénalité, perte, dommage, transfert | Partiel : tests ciblés ajoutés pour réservation distante disponible, annulation, expiration et dommage ; concurrence réelle non testée |
| 3 — Produit | Rôles, catalogue, espace adhérent, statistiques | Partiel : parcours complets par rôle et performance sur le volume cible non validés |
| 4 — Open Library | Import ISBN individuel et par lots, auteurs/éditeur/couverture | Partiel : validation manuelle des données et checksum ISBN à implémenter |
| 5 — Livrer | Docker Compose, Dockerfile, INSTALL.md, CI | Partiel : build CI réussi ; démarrage et smoke test HTTP sur machine vierge à effectuer |

## Contrôles observés

Dernière CI consultée : run 46899122583, commit `cd46d4d`. Résultat : job PHP/MySQL/Doctrine/PHPUnit réussi ; job de build Docker réussi. PHPUnit : 19 tests, 50 assertions.

Cette validation prouve les contrôles exécutés par la CI, pas l'ensemble des parcours utilisateurs ni une installation sur une machine vierge.

## Limites restantes

- Les tests de concurrence multiprocessus et d'isolation des réservations/transferts restent à ajouter.
- L'import Open Library persiste actuellement les données sans étape d'approbation humaine.
- La commande d'expiration doit être planifiée.
- Les pages listent des résultats avec des limites fixes ; pagination et test de charge sur 8 000 documents / 1 500 adhérents restent à faire.
- Le conteneur Compose est configuré en environnement dev avec debug activé ; le profil de production doit être séparé.
- Le dépôt a été créé le jour de l'échéance et appartient à `Zakaria01T`, alors que le règlement exige un dépôt sur le compte GitHub personnel du candidat. Vérifier ce point avant soumission.
