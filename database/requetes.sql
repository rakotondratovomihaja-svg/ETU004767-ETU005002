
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
