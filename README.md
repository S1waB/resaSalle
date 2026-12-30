# RésaSalle

Application web de réservation des **12 salles** de la bibliothèque universitaire, conçue dans le cadre d'un projet étudiant mené avec **Scrum**.

## Problème & Objectif
- **Problème** : les 12 salles sont actuellement réservées sur un cahier papier, et des salles réservées restent vides.
- **Product Goal** : d'ici la séance 8, un étudiant réserve une salle libre en moins d'une minute et l'accueil confirme son arrivée sans formation, sur un prototype testé par de vrais utilisateurs.

## Fonctionnalités du prototype (Sprint 1)
- **Accueil & Services** (`/`) : présentation des services et accès rapide à la recherche, la connexion et l'inscription.
- **US01 — Voir les salles libres** (`/rooms`) : filtrage par date et créneau horaire parmi les 12 salles (nom et capacité), avec bouton de démonstration pour simuler le cas *« aucune salle libre »*.
- **US02 — Réserver une salle** (`/reserve`) : récapitulatif avant validation, blocage des doubles réservations et message de confirmation.
- **US03 — Confirmer son arrivée** (`/reservations`) : confirmation possible dès le début du créneau pendant 15 minutes (statut `Occupée`), sinon passage en statut `Expirée` (avec boutons de simulation du temps).
- **Authentification & Rôles** (`/login`, `/register`) : 3 rôles (`etudiant`, `accueil`, `responsable`) gérés en session.
- **Administration & Journal** (`/admin/users`, `/admin/logs`) : gestion des rôles et journal des actions (auteur, rôle, date, heure), consultable uniquement par le **Responsable**.

## Comptes fictifs de test
Mot de passe pour tous les comptes : `password`
- **Étudiant** : `etudiant@univ.fr`
- **Agent d'accueil** : `accueil@univ.fr`
- **Responsable** : `responsable@univ.fr`

## Stack technique
- **Backend** : Laravel (PHP)
- **Frontend** : Blade, Tailwind CSS
- **Base de données** : MySQL (XAMPP) — *données fictives en session pour le prototype Sprint 1*
- **Versioning** : Git / GitHub

## Installation rapide
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Documentation
- [Contexte du projet](docs/contexte.md)
- [Guide de test utilisateur — Sprint 1](docs/sprint-1.md)
- [Rapport QA — Sprint 1](docs/test-sprint-1.md)
