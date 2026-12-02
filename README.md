# EMC Médiathèques — Challenge PFE 2026

Application de gestion d'un réseau de deux médiathèques (Sujet 4 du Challenge EMC).

**Stack :** Symfony 7.4, PHP 8.3, MySQL 8, Doctrine ORM et migrations, Twig, EasyAdmin, Symfony Security, Open Library, PHPUnit, Docker Compose.

## Fonctions implémentées

- **Catalogue** : œuvres, éditions ISBN, exemplaires physiques par médiathèque, auteurs/contributions, recherche et filtres.
- **Abonnements** : trois formules de démonstration ; quotas, durées et nombres de prolongations.
- **Circulation** : prêts, retours, prolongations conditionnelles, pénalités de retard, exemplaires perdus et abîmés.
- **Réservations** : file d'attente FIFO, retrait 72 heures, transferts inter-sites.
- **Produit** : rôles adhérent, bibliothécaire et administrateur ; espace personnel, back-office et statistiques.
- **Open Library** : import d'édition par ISBN ou par lots (jusqu'à 50), doublons et erreurs réseau traités.
- **Livraison** : Docker Compose et CI GitHub Actions (MySQL, migrations, tests et build Docker).

## Installation

Voir **[INSTALL.md](INSTALL.md)** pour les prérequis, comptes de démonstration et dépannage.

```bash
docker compose up --build -d
docker compose exec -u www-data app php bin/console doctrine:fixtures:load --env=dev --no-interaction
```

Ouvrir **http://localhost:8080**. Attention : le chargement des fixtures réinitialise la base, à utiliser sur une installation de démonstration uniquement.

## Points d'entrée

| Route | Fonction |
|---|---|
| `/` | Accueil |
| `/catalog` | Catalogue et recherche |
| `/login` | Connexion |
| `/account` | Prêts et réservations adhérent |
| `/staff` | Prêts, retours, pertes, dommages et transferts |
| `/staff/stats` | Rotation et popularité des œuvres |
| `/staff/import` | Import Open Library |
| `/admin` | Gestion du catalogue et des abonnés |

## Règles et qualité

La majorité des transitions critiques passent par des services transactionnels ; les emprunts utilisent des verrous pessimistes pour prévenir les double-emprunts et les dépassements de quota. Les montants sont stockés en centimes. Les actions HTTP modifiant les ressources sont protégées par jetons CSRF.

**Tests :** utilisez la base dédiée décrite dans [INSTALL.md](INSTALL.md). La CI contrôle aussi les migrations et l'image Docker. Vérifier la page [Actions](https://github.com/Zakaria01T/emc-mediatheque/actions) pour l'état de la version courante.

## Documentation du challenge

- [Modèle de données](docs/MODELE.md)
- [Décisions métier et hypothèses](docs/DECISIONS.md)
- [Statistiques](docs/STATISTIQUES.md)
- [Intégration Open Library](docs/OPEN_LIBRARY.md)
- [Traces et usage IA](docs/PROMPTS.md)
- [Feuille de route](docs/ROADMAP.md)

## Limites et améliorations envisageables

L'expiration des réservations est disponible sous forme de commande, à planifier périodiquement :

```bash
docker compose exec app php bin/console app:reservations:expire
```

Une application de production devrait ajouter des tests de concurrence multiprocessus, une relecture des métadonnées importées, une pagination complète, suivi des droits entre sites et une configuration des tarifs sans modifier le code. **Les identifiants de fixtures et de Docker Compose sont pour une démonstration locale, pas la production.**

## Sujet et livraison

Sujet 4 — Gestion d'un réseau de médiathèques. Dépôt public et historique Git conservés. Échéance officielle : **2 décembre 2026 à 22h00 (Maroc)**.
