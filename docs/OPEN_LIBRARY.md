# Open Library — Niveau 4

Source gratuite : `https://openlibrary.org/isbn/{isbn}.json`, auteurs `/authors/OL...A.json` et couvertures `covers.openlibrary.org`.

Le formulaire `/staff/import` (bibliothécaire) accepte un ISBN ou jusqu'à 50 ISBN. Le service :
- normalise et valide la forme des ISBN ;
- vérifie d'abord les doublons par ISBN local ;
- importe titre, éditeur, date (année lorsque identifiable), couverture et auteurs si disponibles ;
- préserve une fiche locale existante ; ne remplace pas des données précédemment saisies ;
- rapporte séparément les erreurs par ISBN et poursuit les autres imports.

Limites : absence de contrôle de checksum ISBN, correspondance d'œuvres par titre strict et API externe non garantie. Les requêtes réseau doivent être simulées dans les tests et vérifiées en intégration.
