# Guide de test utilisateur — Sprint 1 (RésaSalle)

**Sprint Goal** : *« Nous savons qui réserve, ce qui bloque et quoi construire en premier. »*

## Prérequis
- Lancer le serveur local : `php artisan serve` (ou accéder via XAMPP).
- Ouvrir l'application dans le navigateur (desktop et/ou mobile).
- Note : toutes les données sont fictives et stockées en **session** (aucune base de données métier, aucune authentification). Utilisez le bouton **« Réinitialiser démo »** en haut à droite pour repartir à zéro à tout moment.

---

## Scénario 1 : Voir les salles libres (US01)
1. Sur la page d'accueil (**Salles libres**), vérifier que **12 salles** (`Salle 01` à `Salle 12`) s'affichent avec leur **nom** et leur **capacité**.
2. Changer la **date** et le **créneau**, puis cliquer sur **Rechercher**.
3. Cliquer sur le bouton de démonstration **« Simuler : aucune salle libre »**.
   - **Attendu** : le message *« Aucune salle libre pour ce créneau. »* s'affiche.
4. Cliquer sur **« Désactiver : aucune salle libre »** pour retrouver la liste.

---

## Scénario 2 : Réserver une salle (US02)
1. Dans la liste des salles libres, cliquer sur **Réserver** sur une salle (ex. `Salle 01`).
2. Sur l'écran **Récapitulatif de la réservation**, vérifier la salle, la capacité, la date et le créneau.
3. Cliquer sur **Confirmer la réservation**.
   - **Attendu** : retour sur la liste avec un message de confirmation, et `Salle 01` n'apparaît plus dans les salles libres pour ce même créneau (aucune double réservation possible).

---

## Scénario 3 : Confirmer son arrivée (US03)
1. Cliquer sur **Mes réservations** dans le menu.
2. Vérifier que la réservation créée apparaît avec le statut **Réservée**.
3. Tester la **simulation du temps** :
   - Cliquer sur **« Avant le créneau »** : le bouton de confirmation n'est pas actif (*« Confirmation disponible au début du créneau »*).
   - Cliquer sur **« Dans les 15 min (arrivée possible) »** : le bouton **Confirmer mon arrivée** apparaît. Cliquer dessus → le statut passe à **Occupée**.
   - Créer une nouvelle réservation, puis cliquer sur **« Après 15 min (expiration) »** → le statut passe automatiquement à **Expirée**.
