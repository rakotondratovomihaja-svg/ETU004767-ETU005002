# Préparation et répartition des tâches

**Projet :** Coopérative de livraison à moto — Antananarivo  
**Technologies :** PHP, FlightPHP MVC et MySQL  
**Dépôt Git :** [ETU004767-ETU005002](https://github.com/rakotondratovomihaja-svg/ETU004767-ETU005002.git)

## 1. Membres du binôme

| Étudiant | Numéro | Identifiant GitHub | Responsabilité |
|---|---|---|---|
| Netanyahou | ETU005002 | `Netanyahou` | Parties impaires à partir de la partie 3 : 3, 5 et 7 |
| Mihajamampionona Koloina Valimbavaka | ETU004767 | `rakotondratovomihaja-svg` | Parties paires à partir de la partie 3 : 4, 6 et 8 |

## 2. Règle de répartition

À partir de la **partie 3** du TODO, les responsabilités sont attribuées selon le numéro de la partie :

- **Parties impaires (3, 5 et 7) : Netanyahou — ETU005002.**
- **Parties paires (4, 6 et 8) : Mihajamampionona — ETU004767.**

La répartition se fait selon le numéro de la partie principale du TODO. Toutes les sous-tâches et tous les livrables d'une partie sont donc confiés au membre responsable de cette partie, même si les requêtes ou éléments à l'intérieur de cette partie possèdent leur propre numérotation.

## 3. Répartition détaillée

### Partie 3 — Saisie des tournées

**Responsable : Netanyahou (ETU005002)**

- [ ] Créer le formulaire de saisie de tournée avec la date et l'heure de début.
- [ ] Ajouter la date et l'heure de fin au formulaire.
- [ ] Permettre la saisie du montant de la recette (frais de livraison encaissés).
- [ ] Permettre la saisie du montant du carburant.
- [ ] Contrôler qu'un livreur ne change pas de moto en cours de tournée.
- [ ] Contrôler que la date et l'heure de fin sont postérieures à celles du début.

**Livrable attendu :** formulaire de saisie des tournées et contrôles de cohérence associés.

### Partie 4 — Requêtes : bénéfices et rentabilité

**Responsable : Mihajamampionona (ETU004767)**

- [ ] Vérifier et maintenir la liste journalière des motos et du livreur correspondant.
- [ ] Ajouter ou vérifier la colonne « kilomètres effectués ».
- [ ] Ajouter ou vérifier la colonne « montant recette ».
- [ ] Ajouter ou vérifier la colonne « montant carburant ».
- [ ] Calculer le bénéfice total par moto : recette − carburant.
- [ ] Calculer le bénéfice total par jour.
- [ ] Identifier les tournées les plus rentables par jour.
- [ ] Regrouper les requêtes dans `database/requetes.sql`, en conservant leur numérotation conformément au sujet.

**Livrable attendu :** requêtes SQL vérifiées et fichier `database/requetes.sql` à jour.

### Partie 5 — Pannes et disponibilité

**Responsable : Netanyahou (ETU005002)**

- [ ] Développer la saisie d'une période de panne pour une moto.
- [ ] Obtenir la liste des motos disponibles à une date donnée, c'est-à-dire celles qui ne sont pas en panne à cette date.
- [ ] Calculer le taux de pannes par mois et par moto, en pourcentage, sur une base de 25 jours de travail par mois.
- [ ] Tester le cas d'une panne qui chevauche deux mois.
- [ ] Vérifier manuellement les résultats sur un exemple.

**Livrable attendu :** gestion des périodes de panne, consultation des motos disponibles et calcul du taux de pannes.

### Partie 6 — Salaire des livreurs

**Responsable : Mihajamampionona (ETU004767)**

- [ ] Développer la saisie du versement minimum par moto.
- [ ] Calculer le versement journalier comme le total des recettes de la moto pour la journée.
- [ ] Appliquer le taux de 25 % lorsque le versement est supérieur ou égal au minimum.
- [ ] Appliquer le taux de 8 % lorsque le versement est inférieur au minimum.
- [ ] Permettre la modification des pourcentages depuis l'application.
- [ ] Afficher le salaire journalier de chaque livreur.
- [ ] Garantir qu'une modification des pourcentages ne change pas les anciens salaires.

**Livrable attendu :** calcul et affichage des salaires journaliers, ainsi que le paramétrage historisé des taux et des minimums.

### Partie 7 — Application web (Flight MVC)

**Responsable : Netanyahou (ETU005002)**

- [ ] Définir et documenter les routes de l'application.
- [ ] Développer la page de liste journalière des motos et des livreurs (requête 1).
- [ ] Développer les pages du bénéfice par moto et du bénéfice par jour (requêtes 2 et 3).
- [ ] Développer la page des tournées les plus rentables par jour (requête 4).
- [ ] Développer les pages relatives aux pannes : saisie, motos disponibles et taux de pannes.
- [ ] Développer la page du salaire journalier et la page de paramétrage des pourcentages.
- [ ] Mettre en place la navigation entre les pages (menu).

**Livrable attendu :** pages web fonctionnelles, routes documentées et navigation intégrée dans Flight MVC.

### Partie 8 — Finalisation

**Responsable : Mihajamampionona (ETU004767)**

- [ ] Tester l'application de bout en bout avec le jeu de données.
- [ ] Vérifier que le dépôt contient les livrables nécessaires : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, le schéma et `README.md`.
- [ ] Rédiger ou mettre à jour le `README.md` : installation, identifiants de test et répartition du travail.
- [ ] Effectuer et pousser le dernier commit avant l'heure limite.
- [ ] Organiser une vérification commune afin que les deux membres soient capables d'expliquer toutes les requêtes.

**Livrable attendu :** application vérifiée, dépôt propre et documentation finale.

## 4. Organisation du travail en binôme

1. Chaque responsable réalise les tâches de sa partie et tient ce fichier à jour.
2. Avant de déclarer une tâche terminée, le responsable vérifie son fonctionnement et les éventuels cas particuliers.
3. Les modifications sont enregistrées dans Git avec des commits explicites, puis poussées sur le dépôt partagé.
4. Lorsqu'une partie dépend du travail de l'autre membre, les deux membres se coordonnent pour intégrer et tester leurs modifications.
5. La vérification finale des requêtes et la capacité à expliquer le projet restent un objectif commun aux deux membres.

---

**Remarque :** ce document définit la répartition des responsabilités. Il ne remplace pas le TODO principal ; les statuts d'avancement doivent continuer à être suivis dans le fichier TODO.
