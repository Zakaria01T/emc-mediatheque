# Installation — EMC Médiathèques

Application de démonstration pour le challenge PFE EMC. Ne pas utiliser les mots de passe de démonstration en production.

## Prérequis
- Docker Engine et plugin Docker Compose
- Ports `8080` disponibles sur la machine hôte

## Lancement

```bash
git clone https://github.com/Zakaria01T/emc-mediatheque.git
cd emc-mediatheque
docker compose up --build -d
```

L'application est accessible sur **http://localhost:8080**.

Le conteneur applicatif attend MySQL puis exécute automatiquement les migrations au démarrage. Les données de démonstration sont chargées via **une commande** (uniquement dans ce contexte de développement) :

```bash
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

**Attention :** cette commande vide les tables ORM existantes avant de créer les données de démonstration ; ne pas l'utiliser sur une base remplie.

## Comptes de démonstration
- Administrateur : `admin@mediatheque.test`
- Bibliothécaire : `agent@mediatheque.test`
- Adhérent : `member@mediatheque.test`
- Mot de passe pour ces comptes de démonstration : `Demo1234!`

## URLs
- `/` : accueil
- `/catalog` : catalogue
- `/login` : connexion
- `/account` : adhérent
- `/staff` : bibliothécaire
- `/staff/import` : Open Library
- `/admin` : EasyAdmin

## Diagnostic

```bash
docker compose ps
docker compose logs --tail=100 app
docker compose logs --tail=100 db
docker compose exec app php bin/console doctrine:schema:validate
docker compose exec app vendor/bin/phpunit -c phpunit.xml.dist
```

Les tests utilisent par défaut une base `mediatheque_test` : la créer si vous lancez PHPUnit dans Docker, ou exécuter les tests via la CI GitHub configurée.

Pour un redémarrage normal : `docker compose up -d`.
Pour arrêter : `docker compose down`. Les données MySQL restent dans le volume `mysql_data`.
Pour tout effacer, y compris les données : `docker compose down -v`.

## Installation sans Docker

Prévoir PHP 8.2+, extensions `pdo_mysql`, `mbstring`, `intl`, Composer 2 et MySQL 8. Puis :

```bash
composer install
cp .env.example .env.local
# Ajuster les secrets et DATABASE_URL dans .env.local
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
php -S localhost:8000 -t public
```

**Statut de validation :** le lancement sur une machine vierge et les tests CI doivent encore être vérifiés. Les scripts sont fournis sans prétendre qu'ils ont déjà été exécutés.
