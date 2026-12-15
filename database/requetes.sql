
USE cooperative_livraison;

-- =====================================================================
--  Q1 : liste par jour des motos et du livreur correspondant
--       (1 ligne = 1 tournée, avec km, recette, carburant)
-- =====================================================================
CREATE OR REPLACE VIEW v_affectations_motos_livreurs AS
SELECT
    t.id            AS tournee_id,
    t.jour_date,
    m.id            AS moto_id,
    m.immatriculation,
    m.modele,
    l.nom,
    l.prenom,
    l.telephone,
    t.recette,
    t.carburant,
    d.distance_km,
    (t.recette - t.carburant) AS benefice
FROM tournees t
JOIN affectations a        ON a.jour_date = t.jour_date AND a.moto_id = t.moto_id
JOIN livreurs l            ON l.id = a.livreur_id
JOIN motos m               ON m.id = t.moto_id
JOIN distances_trajets d   ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id;

-- Kilomètres parcourus par moto (tous jours confondus)
CREATE OR REPLACE VIEW v_distance_parcourue_moto AS
SELECT
    m.id AS moto_id,
    m.immatriculation,
    m.modele,
    SUM(d.distance_km) AS total_km
FROM tournees t
JOIN motos m             ON m.id = t.moto_id
JOIN distances_trajets d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
GROUP BY m.id, m.immatriculation, m.modele;

-- =====================================================================
--  Q2 : total du bénéfice par moto (bénéfice = recette - carburant)
-- =====================================================================
CREATE OR REPLACE VIEW v_benefice_par_moto AS
SELECT
    moto_id,
    immatriculation,
    modele,
    COUNT(*)       AS nb_tournees,
    SUM(recette)   AS total_recette,
    SUM(carburant) AS total_carburant,
    SUM(benefice)  AS total_benefice
FROM v_affectations_motos_livreurs
GROUP BY moto_id, immatriculation, modele;

-- =====================================================================
--  Q3 : total du bénéfice par jour
-- =====================================================================
CREATE OR REPLACE VIEW v_benefice_par_jour AS
SELECT
    jour_date,
    COUNT(*)       AS nb_tournees,
    SUM(recette)   AS total_recette,
    SUM(carburant) AS total_carburant,
    SUM(benefice)  AS total_benefice
FROM v_affectations_motos_livreurs
GROUP BY jour_date;

-- =====================================================================
--  Q4 : tournées les plus rentables par jour
-- =====================================================================
CREATE OR REPLACE VIEW v_benefice_max_par_jour AS
SELECT jour_date, MAX(benefice) AS benefice_max
FROM v_affectations_motos_livreurs
GROUP BY jour_date;

CREATE OR REPLACE VIEW v_tournees_plus_rentables_par_jour AS
SELECT v.*
FROM v_affectations_motos_livreurs v
JOIN v_benefice_max_par_jour mx
  ON mx.jour_date = v.jour_date AND mx.benefice_max = v.benefice;

-- =====================================================================
--  REQUETES
-- =====================================================================

-- 1. Liste par jour des motos et du livreur correspondant
--    (1.a km effectués, 1.b recette, 1.c carburant)
SELECT jour_date, immatriculation, modele, nom, prenom, telephone,
       distance_km, recette, carburant
FROM v_affectations_motos_livreurs
ORDER BY jour_date, immatriculation, tournee_id;

-- 2. Total du bénéfice par moto
SELECT immatriculation, modele, total_benefice
FROM v_benefice_par_moto
ORDER BY total_benefice DESC;

-- 3. Total du bénéfice par jour
SELECT jour_date, total_benefice
FROM v_benefice_par_jour
ORDER BY jour_date;

-- 4. Tournées les plus rentables par jour
SELECT jour_date, tournee_id, immatriculation, nom, prenom, benefice
FROM v_tournees_plus_rentables_par_jour
ORDER BY jour_date;

SET @jour_recherche = '2026-12-01';
SELECT m.id, m.immatriculation, m.modele
FROM motos m
WHERE NOT EXISTS (
    SELECT 1
    FROM pannes p
    WHERE p.moto_id = m.id
      AND @jour_recherche BETWEEN p.debut_date AND p.fin_date
)
ORDER BY m.immatriculation;

SET @debut_mois = '2026-12-01';
SET @fin_mois = LAST_DAY(@debut_mois);
SELECT m.id, m.immatriculation, m.modele,
       COALESCE(p.jours_panne, 0) AS jours_panne,
       LEAST(COALESCE(p.jours_panne, 0), 25) AS jours_panne_retenus,
       ROUND(LEAST(COALESCE(p.jours_panne, 0), 25) * 100.0 / 25, 2) AS taux_panne
FROM motos m
LEFT JOIN (
    SELECT moto_id,
           SUM(DATEDIFF(LEAST(fin_date, @fin_mois), GREATEST(debut_date, @debut_mois)) + 1) AS jours_panne
    FROM pannes
    WHERE debut_date <= @fin_mois
      AND fin_date >= @debut_mois
    GROUP BY moto_id
) p ON p.moto_id = m.id
ORDER BY m.immatriculation;


-- =====================================================================
-- 5. PANNES ET DISPONIBILITE
-- =====================================================================

-- 5.1 Saisie d'une panne
-- INSERT INTO pannes (moto_id, debut_date, fin_date, description)
-- VALUES (?, ?, ?, ?);

-- 5.2 Détection d'une panne chevauchant une période
-- Remplacer les paramètres par les valeurs saisies.
SELECT 1
FROM pannes
WHERE moto_id = 1
  AND debut_date <= '2026-12-02'
  AND fin_date >= '2026-11-29';

-- 5.3 Vérifier qu'une moto n'a pas de tournée pendant une période
SELECT 1
FROM tournees
WHERE moto_id = 1
  AND jour_date BETWEEN '2026-11-29' AND '2026-12-02';

-- 5.4 Motos disponibles à une date donnée
SET @jour_disponibilite = '2026-12-02';

SELECT m.id, m.immatriculation, m.modele
FROM motos m
WHERE NOT EXISTS (
    SELECT 1
    FROM pannes p
    WHERE p.moto_id = m.id
      AND @jour_disponibilite BETWEEN p.debut_date AND p.fin_date
)
ORDER BY m.immatriculation;

-- 5.5 Taux de panne mensuel par moto
-- Base : 25 jours de travail par mois
SET @debut_mois = '2026-11-01';
SET @fin_mois = LAST_DAY(@debut_mois);

SELECT
    m.id,
    m.immatriculation,
    m.modele,
    COALESCE(p.jours_panne, 0) AS jours_panne,
    LEAST(COALESCE(p.jours_panne, 0), 25) AS jours_panne_retenus,
    ROUND(
        LEAST(COALESCE(p.jours_panne, 0), 25) * 100.0 / 25,
        2
    ) AS taux_panne
FROM motos m
LEFT JOIN (
    SELECT
        moto_id,
        SUM(
            DATEDIFF(
                LEAST(fin_date, @fin_mois),
                GREATEST(debut_date, @debut_mois)
            ) + 1
        ) AS jours_panne
    FROM pannes
    WHERE debut_date <= @fin_mois
      AND fin_date >= @debut_mois
    GROUP BY moto_id
) p ON p.moto_id = m.id
ORDER BY m.immatriculation;


-- =====================================================================
-- 6. SALAIRES DES LIVREURS
-- =====================================================================

-- 6.1 Versement du jour par moto et livreur
CREATE OR REPLACE VIEW v_versements_jour AS
SELECT
    a.jour_date,
    a.moto_id,
    a.livreur_id,
    COALESCE(SUM(t.recette), 0) AS versement
FROM affectations a
LEFT JOIN tournees t
       ON t.jour_date = a.jour_date
      AND t.moto_id = a.moto_id
GROUP BY a.jour_date, a.moto_id, a.livreur_id;

-- 6.2 Salaire journalier avec pourcentage historique
CREATE OR REPLACE VIEW v_salaires_livreurs_jour AS
SELECT
    v.jour_date,
    v.livreur_id,
    l.nom,
    l.prenom,
    v.moto_id,
    m.immatriculation,
    m.modele,
    v.versement,
    vm.montant AS versement_minimum,

    CASE
        WHEN vm.montant IS NULL OR ps.id IS NULL THEN NULL
        WHEN v.versement >= vm.montant THEN ps.taux_haut
        ELSE ps.taux_bas
    END AS taux_applique,

    CASE
        WHEN vm.montant IS NULL OR ps.id IS NULL THEN NULL
        WHEN v.versement >= vm.montant
            THEN ROUND(v.versement * ps.taux_haut / 100, 2)
        ELSE
            ROUND(v.versement * ps.taux_bas / 100, 2)
    END AS salaire
FROM v_versements_jour v
JOIN livreurs l ON l.id = v.livreur_id
JOIN motos m ON m.id = v.moto_id
LEFT JOIN versements_minimums vm
       ON vm.moto_id = v.moto_id
      AND vm.effet_date = (
          SELECT MAX(x.effet_date)
          FROM versements_minimums x
          WHERE x.moto_id = v.moto_id
            AND x.effet_date <= v.jour_date
      )
LEFT JOIN parametres_salaires ps
       ON ps.effet_date = (
          SELECT MAX(y.effet_date)
          FROM parametres_salaires y
          WHERE y.effet_date <= v.jour_date
       );

-- 6.3 Affichage des salaires journaliers
SELECT *
FROM v_salaires_livreurs_jour
ORDER BY jour_date, nom, prenom;

-- 6.4 Historique des pourcentages
SELECT id, taux_haut, taux_bas, effet_date
FROM parametres_salaires
ORDER BY effet_date DESC;

-- 6.5 Historique des versements minimums
SELECT
    vm.id,
    vm.moto_id,
    m.immatriculation,
    m.modele,
    vm.montant,
    vm.effet_date
FROM versements_minimums vm
JOIN motos m ON m.id = vm.moto_id
ORDER BY vm.effet_date DESC, m.immatriculation;

-- 6.6 Insertion ou modification des pourcentages
INSERT INTO parametres_salaires (taux_haut, taux_bas, effet_date)
VALUES (25, 8, '2026-12-08')
ON DUPLICATE KEY UPDATE
    taux_haut = VALUES(taux_haut),
    taux_bas = VALUES(taux_bas);

-- 6.7 Insertion ou modification du versement minimum d'une moto
INSERT INTO versements_minimums (moto_id, montant, effet_date)
VALUES (1, 40000, '2026-12-08')
ON DUPLICATE KEY UPDATE
    montant = VALUES(montant);