# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ                             | Valeur                                                              |
| --------------------------------- | ------------------------------------------------------------------- |
| Étudiant 1 : nom, prénom          | RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka                 |
| Étudiant 1 : numéro étudiant      | ETU004767                                                           |
| Étudiant 1 : user Git             | rakotondratovomihaja-svg                                            |
| Étudiant 2 : nom, prénom          | RAZAFIMAHALEO Peter Précieux Netanyahou                             |
| Étudiant 2 : numéro étudiant      | ETU005002                                                           |
| Étudiant 2 : user Git             | Netanyahou                                                          |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL                                                               |
| Lien du dépôt Git                 | https://github.com/rakotondratovomihaja-svg/ETU004767-ETU005002.git |
| Date de dernière mise à jour      |                                                                     |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | / 6 |
| 1. Conception de la base | / 8 |
| 2. Jeu de données de test | / 6 |
| 3. Saisie des tournées | / 5 |
| 4. Requêtes : bénéfices et rentabilité | / 6 |
| 5. Pannes et disponibilité | / 5 |
| 6. Salaire des livreurs | / 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation

| ✔     | Tâche                                                                      | Qui                      | Statut  | Remarque |
| ----- | -------------------------------------------------------------------------- | ------------------------ | ------- | -------- |
| [ x ] | Dépôt Git créé et partagé avec l'enseignant                                |Mihajamampionona Koloina Valimbavaka | Fini    |          |
| [ x ] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée |Mihajamampionona Koloina Valimbavaka | Fini    |          |
| [ x ] | Structure MVC en place (`controllers`, `models`, `views`, `config`)        |Mihajamampionona Koloina Valimbavaka | Fini    |          |
| [ x ] | Connexion à la base configurée et testée                                   |Mihajamampionona Koloina Valimbavaka | Fini    |          |
| [ x ] | Répartition des tâches entre les deux membres du binôme                    | Netanyahou               | Fini |          |
| [ x ]   | Lecture complète du sujet et liste des questions au besoin                 | Netanyahou               | Fini |          |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) |rakotondratovomihaja-svg  | fini | |
| [ x ] | Modèle conceptuel de données (MCD) dessiné |Mihajamampionona Koloina Valimbavaka  | fini | |
| [ x ] | Modèle logique de données (MLD) rédigé |Mihajamampionona Koloina Valimbavaka  | fini | |
| [ x ] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Mihajamampionona Koloina Valimbavaka | fini | |
| [ x ] | Distance en km définie par couple (dépôt de départ, zone de livraison) |Mihajamampionona Koloina Valimbavaka  | fini | |
| [ x ] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone |Mihajamampionona Koloina Valimbavaka  | fini | |
| [ x ] | Table des pannes de moto (date de début, date de fin) |rakotondratovomihaja-svg  | fini | |
| [ x ] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) |Mihajamampionona Koloina Valimbavaka  | fini | |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Script `insert_data.sql` créé | Mihajamampionona Koloina Valimbavaka  | Fini | |
| [ x ] | Au moins 4 motos et 4 livreurs | Mihajamampionona Koloina Valimbavaka | Fini | |
| [ x ] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances |Mihajamampionona Koloina Valimbavaka  | Fini | |
| [ x ] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Mihajamampionona Koloina Valimbavaka | Fini | |
| [ x ] | Cas particuliers présents : un livreur sur deux motos à deux jours différents |Mihajamampionona Koloina Valimbavaka  | Fini | |
| [ x ] | Pannes insérées, dont une qui chevauche deux mois |Mihajamampionona Koloina Valimbavaka  | Fini | |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Formulaire de saisie : date et heure de début | Netanyahou | Fini | |
| [ x ] | Formulaire de saisie : date et heure de fin | Netanyahou | Fini | |
| [ x ] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Netanyahou | Fini | |
| [ x ] | Formulaire de saisie : montant du carburant | Netanyahou | Fini | |
| [ x ] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Netanyahou | Fini | |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | 1. Liste par jour des motos et du livreur correspondant |Mihajamampionona Koloina Valimbavaka  | fait | |
| [ x ] | 1.a Colonne « kilomètres effectués » | Mihajamampionona Koloina Valimbavaka| fait | |
| [ x ] | 1.b Colonne « montant recette » | Mihajamampionona Koloina Valimbavaka| fait | |
| [ x ] | 1.c Colonne « montant carburant » |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant |Mihajamampionona Koloina Valimbavaka |fait | |
| [ x ] | 3. Total du montant bénéfice par jour | Mihajamampionona Koloina Valimbavaka| fait| |
| [ x ] | 4. Tournées les plus rentables par jour | Mihajamampionona Koloina Valimbavaka| fait | |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Saisie d'une période de panne pour une moto | Netanyahou | Fin | |
| [ x ] | 1. Motos disponibles à une date donnée (non en panne à cette date) | Netanyahou | Fin | |
| [ x ] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | Netanyahou | Fin | |
| [ x ] | Cas testé : panne à cheval sur deux mois | Netanyahou | Fin | |
| [ x ] | Résultats vérifiés à la main sur un exemple | Netanyahou | Fin | |

## 6. Salaire des livreurs 

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Saisie du versement minimum par moto | Mihajamampionona Koloina Valimbavaka| fait | |
| [ x ] | Versement du jour = total des recettes de la moto pour la journée | Mihajamampionona Koloina Valimbavaka| fait | |
| [ x ] | Règle : 25 % du versement si versement ≥ minimum |Mihajamampionona Koloina Valimbavaka | fait | | 
| [ x ] | Règle : 8 % du versement si versement < minimum | Mihajamampionona Koloina Valimbavaka| fait | |
| [ x ] | Pourcentages (25 % et 8 %) modifiables depuis l'application |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | Affichage du salaire journalier de chaque livreur |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés |Mihajamampionona Koloina Valimbavaka | fait | |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Routes définies et documentées | Netanyahou | Fini | |
| [ ] | Page liste journalière motos / livreurs (requête 1) | Netanyahou | Fini | |
| [ x ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | Netanyahou | Fini | |
| [ x ] | Page des tournées les plus rentables par jour (requête 4) | Netanyahou | Fini | |
| [ x ] | Pages pannes : saisie, motos disponibles, taux de pannes | Netanyahou | Fini | |
| [ x ] | Page salaire journalier et page de paramétrage des pourcentages | Netanyahou | Fini | |
| [ x ] | Navigation entre les pages (menu) | Netanyahou | Fini | |
## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ x ] | Application testée de bout en bout avec le jeu de données |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | `README.md` : installation, identifiants de test, répartition du travail |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | Dernier commit poussé avant l'heure limite |Mihajamampionona Koloina Valimbavaka | fait | |
| [ x ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes |Mihajamampionona Koloina Valimbavaka | fait | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |


