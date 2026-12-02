# Décisions de conception — 2026-12-02

1. **Œuvre vs édition** : une œuvre possède plusieurs éditions. Chaque édition possède des exemplaires identifiés individuellement par code-barres.
2. **Réservations inter-sites** : autorisées. Un transfert est créé lorsque l'exemplaire retourné se trouve dans un autre site.
3. **Délai de retrait** : 72 heures à compter de la disponibilité sur le site choisi.
4. **Contributeurs** : association Contribution reliant œuvre, personne et rôle (auteur/traducteur/illustrateur).
5. **Open Library** : enrichissement sans écrasement de données éditées manuellement ; données manquantes conservées à null.

## Règles métier supplémentaires
- Les frais sont stockés en centimes.
- Quotas et durées sont définis par abonnement.
- Les réservations sont servies en FIFO selon createdAt puis id.
- Un retour peut générer une pénalité de retard : tout jour entamé après échéance est compté.
- Les prêts et retours verrouillent les enregistrements concernés en transaction.
- Le catalogue est public ; les opérations métier sont réservées aux utilisateurs autorisés.
- Les frais de perte (25,00 unités) et de dommage (10,00 unités) sont des montants de démonstration configurables via les arguments du service, non une décision tarifaire officielle.
- La pénalité de retard est calculée au retour, pas en temps réel tant que le prêt reste actif.
- Une réservation en transit ne peut pas être annulée dans cette première implémentation.
