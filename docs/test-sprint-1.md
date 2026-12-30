# Rapport de test QA — Sprint 1 (RésaSalle)

## 1. Plan de test

### Tests automatisés (`tests/Feature/Sprint1Test.php`)
- **US01** :
  1. Affichage des 12 salles libres avec nom et capacité (`GET /`).
  2. Affichage du message « Aucune salle libre pour ce créneau. » via le bouton démo (`POST /demo/no-rooms`).
  3. Signalement d'une date passée ou d'un créneau manquant *(règle à confirmer)*.
- **US02** :
  4. Affichage du récapitulatif avant validation (`GET /reserve`).
  5. Confirmation affichée après validation (`POST /reserve`).
  6. Blocage de la double réservation sur la même salle et le même créneau (`POST /reserve` répété).
- **US03** :
  7. Confirmation impossible avant le début du créneau (`phase = before`).
  8. Confirmation à 14 min 59 s → statut `Occupée` (`phase = within_15`).
  9. Comportement à **15 min 00 s** *(règle ambiguë à clarifier : inclusif ou expiré ?)*.
  10. Après 15 min sans confirmation → statut `Expirée` (`phase = after_15`).

### Tests dans le navigateur
- Parcours complet `US01 > US02 > US03`.
- Vérification responsive aux largeurs `375 px`, `768 px`, `1280 px` (aucun débordement horizontal).
- Navigation au clavier et lisibilité des messages en français.

---

## 2. Résultats des tests

> **Blocage d'exécution** : `vendor/autoload.php` est absent du projet (`composer install` n'a pas été exécuté). Aucun test automatisé ni serveur local (`php artisan serve`) n'a donc pu être exécuté.

| ID | Story | Étapes | Résultat attendu | Résultat obtenu | Statut | Gravité |
|---|---|---|---|---|---|---|
| T01 | US01 | `GET /` | 12 salles libres affichées avec nom et capacité | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T02 | US01 | `POST /demo/no-rooms` puis `GET /` | Message « Aucune salle libre pour ce créneau. » | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T03 | US01 | `GET /?date=2020-01-01` et `GET /?slot=` | Signalement date passée / créneau manquant | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | À confirmer (règle) |
| T04 | US02 | `GET /reserve?room_id=1...` | Récapitulatif affiché avant validation | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T05 | US02 | `POST /reserve` | Message de confirmation affiché | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T06 | US02 | Double `POST /reserve` même salle/créneau | Double réservation bloquée | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T07 | US03 | `phase = before` puis `POST /reservations/{id}/confirm` | Confirmation refusée | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T08 | US03 | `phase = within_15` (14 min 59 s) puis confirmation | Statut `Occupée` | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T09 | US03 | À 15 min 00 s exactes | Règle ambiguë (inclusif vs expiré) | Non exécuté — **question posée au PO** | **non exécuté** | Moyen (ambiguïté) |
| T10 | US03 | `phase = after_15` puis `GET /reservations` | Statut `Expirée` | Non exécuté (`vendor/autoload.php` manquant) | **non exécuté** | Bloquant (environnement) |
| T11 | E2E / UI | Parcours `US01 > US02 > US03` + `375px`, `768px`, `1280px` + clavier | Parcours fluide, 0 débordement horizontal, navigation clavier OK | Non exécuté (serveur Laravel impossible sans `vendor/`) | **non exécuté** | Bloquant (environnement) |
