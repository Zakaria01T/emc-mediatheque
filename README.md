# EMC Médiathèques — Challenge PFE 2026

**Sujet 4 : Gestion d'un réseau de médiathèques** (deux sites, livres, BD, DVD, abonnés, prêts et réservations).

## Stack
Symfony 7.4, PHP 8.2+, MySQL 8, Doctrine ORM, Twig et EasyAdmin.

## Démarrage (à valider)

```bash
composer install
cp .env.example .env.local
# Editer DATABASE_URL et APP_SECRET dans .env.local
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
symfony server:start
```

## État des niveaux

- Niveau 1 : en cours (modèle et CRUD non livrés).
- Niveau 2 : non livré.
- Niveau 3 : non livré.
- Niveau 4 : non livré.
- Niveau 5 : non livré.

Le squelette est écrit depuis ChatGPT et **n'est pas encore testé par Composer dans un environnement PHP connecté**. Le verrou Composer n'est pas généré ; les versions seront résolues à l'installation.

## Documentation

- [Modèle de données](docs/MODELE.md)
- [Décisions métier](docs/DECISIONS.md)
- [Journal IA](docs/PROMPTS.md)
- [Phases](docs/ROADMAP.md)

Challenge individuel, rendu avant le 2 décembre 2026 à 22h00 (heure du Maroc).
