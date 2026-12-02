# Statistiques — Niveau 3

- **Rotation 30 jours** : nombre de prêts démarrés sur les 30 derniers jours / nombre d'exemplaires actuellement dans le catalogue. Il s'agit d'un indicateur simple de fréquence, et non d'un taux annuel.
- **Œuvres les plus empruntées** : nombre historique de prêts associé aux exemplaires de chaque œuvre, classé décroissant.
- **Jamais empruntées** : œuvres dont les exemplaires n'ont aucun prêt enregistré.

Route protégée `/staff/stats`. Les calculs sont basés sur MySQL ; les résultats des filtres « populaires » et « jamais empruntées » portent sur toutes les périodes.
