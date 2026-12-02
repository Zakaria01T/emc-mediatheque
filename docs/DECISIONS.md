# Décisions métier — Sujet 4

Ce document répond explicitement aux cinq questions ouvertes de l'énoncé.

## 1. Deux éditions d'un même roman sont-elles la même œuvre ?

Oui. `Work` représente l'œuvre intellectuelle ; `Edition` représente une publication concrète (ISBN, éditeur, année, couverture) ; `Copy` représente un exemplaire physique localisé dans une médiathèque. Plusieurs éditions peuvent donc référencer la même œuvre, et chaque édition peut posséder plusieurs exemplaires.

## 2. Peut-on réserver un document disponible uniquement dans l'autre site ?

Oui. La réservation indique la médiathèque de retrait. Si un exemplaire est disponible sur le site demandé, il est immédiatement mis de côté. Si un exemplaire est disponible uniquement sur l'autre site, un transfert inter-sites est créé et la réservation passe à `in_transit`. Si aucun exemplaire n'est disponible, elle rejoint la file FIFO et sera servie au prochain retour.

## 3. Combien de temps le document reste-t-il mis de côté ?

72 heures à partir de son arrivée et de son passage au statut `ready`. Après ce délai, la réservation expire et l'exemplaire est proposé au prochain adhérent de la file. La commande `app:reservations:expire` réalise cette opération ; elle doit être exécutée périodiquement par l'exploitant.

## 4. Comment représenter les auteurs, traducteurs et illustrateurs ?

Les personnes sont stockées dans `Contributor`. Une entité `Contribution` relie une personne à une œuvre avec un rôle textuel contrôlé par l'interface et les services (par exemple `author`, `translator`, `illustrator`). Cette relation permet plusieurs contributeurs et plusieurs rôles pour une œuvre.

## 5. Que faire si Open Library renvoie des données incomplètes ou différentes ?

Les champs absents restent nuls et ne doivent jamais écraser une donnée locale déjà renseignée. L'import enrichit une fiche existante par ISBN ou crée une nouvelle édition. Les métadonnées récupérées doivent être relues par un bibliothécaire avant leur usage comme référence définitive ; l'import actuel enregistre automatiquement les données reçues et cette validation manuelle reste une amélioration à implémenter.

## Autres règles retenues

- Les réservations actives d'un même adhérent pour une même œuvre sont limitées à une seule.
- La file est ordonnée par date de création, puis identifiant.
- Les durées, quotas, prolongations et pénalités journalières proviennent de la formule.
- Les montants de pénalité sont stockés en centimes.
- Les montants forfaitaires de perte et de détérioration sont actuellement définis dans le service ; leur paramétrage par formule ou par catalogue reste à faire.

## Historique des correctifs techniques

- Le nom SQL de l'état d'exemplaire est `condition_state`.
- L'ISBN est unique lorsqu'il est renseigné.
- Les mots de passe saisis dans EasyAdmin sont hachés avant persistance.
- Le CRUD ne permet pas de modifier directement les états métier d'un exemplaire.
- Le verrou pessimiste sur l'adhérent sérialise les emprunts concurrents.
