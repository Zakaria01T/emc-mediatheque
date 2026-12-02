# État de livraison — 2 décembre 2026

| Niveau | Éléments vérifiés ou disponibles |
|---|---|
| 1 — Modéliser | Migrations appliquées sur un volume MySQL neuf, modèle Doctrine validé, 300 œuvres, 600 exemplaires, historiques de prêts et back-office. |
| 2 — Règles | La suite PHPUnit sur MySQL passe avec 25 tests et 69 assertions, dont les scénarios de prêt, d’attente FIFO, de retour, de pénalité et de transfert. |
| 3 — Produit | Connexions HTTP vérifiées pour l’adhérent, le bibliothécaire et l’administrateur. L’accès à l’espace du personnel est refusé à un adhérent. |
| 4 — Open Library | Import individuel et par lots, validation ISBN et tests d’intégration avec réponses simulées. |
| 5 — Livrer | Image construite, routage Apache et ressources EasyAdmin vérifiés en HTTP, procédure ZIP détaillée dans INSTALL.md. |

## Correctifs de livraison

La console Symfony utilisait le noyau HTTP. Le point d’entrée a été corrigé afin que les commandes exécutent les migrations, les diagnostics et les fixtures. Une migration additive aligne les index et les dates MySQL avec Doctrine en conservant les index métier. Les scénarios FIFO ont été corrigés pour enregistrer l’état indisponible des exemplaires avant de réserver. Twig Component a été ajouté au verrou Composer pour rendre les composants EasyAdmin.

## Limites

Les tests de concurrence multiprocessus, la mesure de charge sur le volume cible et la relecture des métadonnées Open Library dans un écran dédié restent à réaliser. La commande d’expiration des réservations reste à planifier. La validation de l’import utilise des données simulées. Les corrections livrées ici ont été vérifiées localement.
