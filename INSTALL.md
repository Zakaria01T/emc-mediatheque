# Installation — EMC Médiathèques

Application de démonstration pour le challenge PFE EMC. Ne pas utiliser les mots de passe de démonstration en production.

## Prérequis
- Docker Engine et plugin Docker Compose
- Port `8080` disponible ou un autre port via `MEDIATHEQUE_PORT=8081`

## Lancement

Extrayez le ZIP et ouvrez un terminal dans le dossier `emc-mediatheque`, qui contient `compose.yaml`.

```bash
docker compose up --build -d
```

L'application est accessible sur **http://localhost:8080**.

Le conteneur applicatif attend MySQL, exécute les migrations et installe les ressources EasyAdmin. Une fois la page d’accueil accessible, vous pouvez charger la démonstration. Les données de démonstration sont chargées via **une commande** (uniquement dans ce contexte de développement) :

```bash
docker compose exec -u www-data app php bin/console doctrine:fixtures:load --env=dev --no-interaction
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
```

## Tests sur une base dédiée

Les tests d’intégration recréent les tables. Préparez la base `mediatheque_test` en conservant la base de démonstration séparée :

```bash
docker compose exec -T db sh -ec 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS mediatheque_test; GRANT ALL PRIVILEGES ON mediatheque_test.* TO app@\"%\";"'
docker compose exec -u www-data app sh -ec 'export APP_ENV=test; export DATABASE_URL="$(printf %s "$DATABASE_URL" | sed "s|/mediatheque?|/mediatheque_test?|")"; vendor/bin/phpunit -c phpunit.xml.dist'
```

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

**Validation locale :** démarrage Docker sur un volume MySQL neuf, migrations, validation Doctrine, chargement des fixtures et connexions HTTP des trois rôles. La suite locale compte 25 tests et 69 assertions.
