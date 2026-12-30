# Contexte du projet — RésaSalle

## Problème
Les 12 salles de la bibliothèque universitaire sont actuellement réservées sur un cahier papier, et des salles réservées restent vides (no-show / réservations non honorées).

## Product Goal
D'ici la séance 8, un étudiant réserve une salle libre en moins d'une minute et l'accueil confirme son arrivée sans formation, sur un prototype testé par de vrais utilisateurs.

## Utilisateurs
- **Étudiant** : cherche, réserve, confirme ou annule.
- **Agent d'accueil** : suit les réservations et les arrivées, sans formation.
- **Responsable** : gère les salles et les règles.

## Organisation (Scrum)
4 Sprints, de la séance 4 à la séance 8 :
1. **Sprint 1** : Le besoin est compris (maquettes basse fidélité).
2. **Sprint 2** : Le parcours principal est validé (prototype cliquable).
3. **Sprint 3** : Le produit couvre tous ses utilisateurs.
4. **Sprint 4** : Le produit est prêt à développer.

## Vocabulaire & Règles
- **Statuts d'une réservation** : `Réservée`, `Occupée`, `Expirée`.
- **Règle à valider** : 15 minutes pour confirmer son arrivée.

## Stack technique
- Laravel, Blade, Tailwind CSS, MySQL (XAMPP), Git.
- Interface en français, responsive (mobile, tablette, ordinateur).

## Definition of Done (DoD)
- Maquetté et navigable ;
- Critères d'acceptation écrits et vérifiables ;
- Testé par une personne extérieure à l'équipe, retours notés ;
- Relu par un autre membre ;
- Données et règles de gestion décrites ;
- Espace partagé à jour ;
- Interface responsive.

## Règles de travail
- Développer uniquement les stories du Sprint en cours.
- Ne jamais inventer ni règle de gestion ni retour utilisateur : poser la question.
- Ne jamais déclarer une story "Done" : c'est à l'équipe de le décider.
