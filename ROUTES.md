# Documentation des routes

Base locale : `http://localhost:8000`

Les pages HTML sont servies par FlightPHP. Les méthodes GET affichent les pages ou effectuent les recherches ; les méthodes POST traitent les formulaires. Les groupes métier utilisent `SecurityHeadersMiddleware`.

| Méthode | URL | Action |
|---|---|---|
| GET | `/` | Page d'accueil et menu principal |
| GET | `/tournees/nouvelle` | Afficher le formulaire de saisie d'une tournée |
| POST | `/tournees/enregistrer` | Enregistrer une tournée |
| GET | `/benefices-et-rentabilite/journal-list-moto-livreurs` | Afficher le journal journalier des motos et livreurs |
| GET | `/benefices-et-rentabilite/benefice-par-moto` | Afficher le bénéfice total par moto |
| GET | `/benefices-et-rentabilite/benefice-par-jour` | Afficher le bénéfice total par jour |
| GET | `/benefices-et-rentabilite/tournees-rentables` | Afficher les tournées les plus rentables par jour |
| GET | `/pannes/nouvelle` | Afficher le formulaire et l'historique des pannes |
| POST | `/pannes/enregistrer` | Enregistrer une période de panne |
| GET | `/pannes/motos-disponibles?jour_date=AAAA-MM-JJ` | Rechercher les motos non en panne à la date indiquée |
| GET | `/pannes/taux-mensuel?mois=AAAA-MM` | Calculer le taux mensuel de panne par moto |
| GET | `/salaire-livreurs/salaires-journaliers` | Afficher les salaires journaliers |
| GET | `/salaire-livreurs/parametres` | Afficher l'historique des taux et versements minimums |
| POST | `/salaire-livreurs/parametres/taux` | Enregistrer de nouveaux pourcentages avec une date d'effet |
| POST | `/salaire-livreurs/parametres/versement-minimum` | Enregistrer le versement minimum d'une moto |

## Paramètres des recherches

- `jour_date` doit être une date au format `AAAA-MM-JJ`.
- `mois` doit être au format `AAAA-MM`.
- Les formulaires POST transmettent leurs champs au contrôleur indiqué par la route.

## Routes techniques

| Méthode | URL | Action |
|---|---|---|
| GET | `/test-db` | Vérifier la connexion et afficher le nom de la base |
| GET | `/hello-world/@name` | Route d'exemple du squelette FlightPHP |
| GET | `/api/users` | Route API d'exemple du squelette |
| GET | `/api/users/@id:[0-9]` | Consulter un utilisateur d'exemple |
| POST | `/api/users/@id:[0-9]` | Modifier un utilisateur d'exemple |

Les routes API et `hello-world` sont conservées depuis le squelette FlightPHP ; elles ne font pas partie des fonctions métier de la coopérative.
