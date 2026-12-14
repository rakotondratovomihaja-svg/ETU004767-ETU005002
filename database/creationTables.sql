-- =====================================================================
--  TP Préparation Examen – Décembre 2026
--  Coopérative de livraison à moto – Antananarivo
--  Fichier : creationTables.sql   |   SGBD : MySQL 8.0.16+ (InnoDB)
-- =====================================================================
--  CONVENTIONS
--   - Montants en Ariary (DECIMAL(12,2)).
--   - Taux en pourcentage (ex : 25.00 = 25 %).
--   - Distances en km.
--   - Une "tournée" = ALLER (dépôt -> zone) + RETOUR (zone -> dépôt).
--     La distance enregistrée est la distance TOTALE (aller + retour).
--
--  REGLES DE GESTION GARANTIES PAR LA BASE
--   R1. Un livreur travaille sur UNE seule moto par jour.
--   R2. Une moto est conduite par UN seul livreur par jour.
--       => un livreur peut changer de moto d'un jour à l'autre,
--          jamais en cours de tournée (la tournée hérite de l'affectation
--          du jour).
--   R3. La distance d'une tournée est connue à l'avance (dépôt + zone).
--   R4. Les taux de salaire et les versements minimums sont HISTORISES
--       (date d'effet) : modifier une valeur ne change jamais le calcul
--       des anciens salaires.
-- =====================================================================

CREATE DATABASE cooperative_livraison ;

USE cooperative_livraison;



CREATE TABLE motos (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    immatriculation  VARCHAR(20)  NOT NULL,
    modele           VARCHAR(60)  NOT NULL,
    CONSTRAINT pk_motos PRIMARY KEY (id),
    CONSTRAINT uq_moto_immatriculation UNIQUE (immatriculation)
) ;

-- Livreurs
CREATE TABLE livreurs (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom         VARCHAR(60)  NOT NULL,
    prenom      VARCHAR(60)  NOT NULL,
    telephone   VARCHAR(20)  NULL,
    CONSTRAINT pk_livreurs PRIMARY KEY (id)
) ;

-- Dépôts de départ (point A)
CREATE TABLE depots (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom       VARCHAR(80)  NOT NULL,
    CONSTRAINT pk_depots PRIMARY KEY (id),
    CONSTRAINT uq_depot_nom UNIQUE (nom)
) ;

-- Zones de livraison (point B)
CREATE TABLE zones_livraison (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom      VARCHAR(80)  NOT NULL,
    CONSTRAINT pk_zones_livraison PRIMARY KEY (id),
    CONSTRAINT uq_zones_livraison_nom UNIQUE (nom)
) ;

-- Distance connue à l'avance pour chaque couple (dépôt, zone)
CREATE TABLE distances_trajets (
    depot_id     INT UNSIGNED  NOT NULL,
    zone_id      INT UNSIGNED  NOT NULL,
    distance_km  DECIMAL(6,2)  NOT NULL COMMENT 'Distance totale aller + retour',
    CONSTRAINT pk_distances_trajets PRIMARY KEY (depot_id, zone_id),
    CONSTRAINT fk_distances_trajets_depot FOREIGN KEY (depot_id) REFERENCES depots (id),
    CONSTRAINT fk_distances_trajets_zone  FOREIGN KEY (zone_id)  REFERENCES zones_livraison (id),
    CONSTRAINT ck_distance_positive CHECK (distance_km > 0)
) ;

-- =====================================================================
--  2. PARAMETRES HISTORISES (salaire)
-- =====================================================================

CREATE TABLE parametres_salaires (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    taux_haut     DECIMAL(5,2)  NOT NULL COMMENT '% si versement >= versement minimum',
    taux_bas      DECIMAL(5,2)  NOT NULL COMMENT '% si versement <  versement minimum',
    effet_date    DATE          NOT NULL,
    CONSTRAINT pk_parametres_salaires PRIMARY KEY (id),
    CONSTRAINT uq_parametres_salaires_effet_date UNIQUE (effet_date),
    CONSTRAINT ck_parametre_taux CHECK (
        taux_bas >= 0 AND taux_haut <= 100 AND taux_bas <= taux_haut
    )
) ;

-- Versement minimum par moto, également historisé.
CREATE TABLE versements_minimums (
    id                INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    moto_id           INT UNSIGNED   NOT NULL,
    montant           DECIMAL(12,2)  NOT NULL,  
    effet_date        DATE           NOT NULL,
    CONSTRAINT pk_versements_minimums PRIMARY KEY (id),
    CONSTRAINT uq_versements_minimums_moto_date UNIQUE (moto_id, effet_date),
    CONSTRAINT fk_versements_minimums_moto FOREIGN KEY (moto_id) REFERENCES motos (id),
    CONSTRAINT ck_versement_montant CHECK (montant >= 0)
) ;

-- =====================================================================
--  3. PANNES
-- =====================================================================

-- Période d'immobilisation d'une moto (jours inclus, fin_date comprise).
CREATE TABLE pannes (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    moto_id      INT UNSIGNED  NOT NULL,
    debut_date   DATE          NOT NULL,
    fin_date     DATE          NOT NULL,
    description  VARCHAR(255)  NULL,
    CONSTRAINT pk_pannes PRIMARY KEY (id),
    CONSTRAINT fk_pannes_moto FOREIGN KEY (moto_id) REFERENCES motos (id),
    CONSTRAINT ck_panne_dates CHECK (fin_date >= debut_date),
    INDEX idx_pannes_moto_dates (moto_id, debut_date, fin_date)
) ;

-- =====================================================================
--  4. ACTIVITE
-- =====================================================================

-- Affectation du jour : quel livreur conduit quelle moto ce jour-là.
CREATE TABLE affectations (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    jour_date    DATE         NOT NULL,
    moto_id      INT UNSIGNED NOT NULL,
    livreur_id   INT UNSIGNED NOT NULL,
    CONSTRAINT pk_affectations PRIMARY KEY (id),
    CONSTRAINT uq_affectations_moto_jour    UNIQUE (jour_date, moto_id),     -- R2
    CONSTRAINT uq_affectations_livreur_jour UNIQUE (jour_date, livreur_id),  -- R1
    CONSTRAINT fk_affectations_moto    FOREIGN KEY (moto_id)    REFERENCES motos (id),
    CONSTRAINT fk_affectations_livreur FOREIGN KEY (livreur_id) REFERENCES livreurs (id)
) ;

-- Tournée : un départ du dépôt vers une zone (aller) puis retour au dépôt.
-- Le livreur n'est pas stocké ici : il est déduit de l'affectation
-- (jour_date, moto_id), ce qui évite toute incohérence.
CREATE TABLE tournees (
    id           INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    jour_date    DATE           NOT NULL,
    moto_id      INT UNSIGNED   NOT NULL,
    depot_id     INT UNSIGNED   NOT NULL,
    zone_id      INT UNSIGNED   NOT NULL,
    debut_date   DATETIME       NOT NULL,
    fin_date     DATETIME       NOT NULL,
    recette      DECIMAL(12,2)  NOT NULL ,
    carburant    DECIMAL(12,2)  NOT NULL ,
    CONSTRAINT pk_tournees PRIMARY KEY (id),
    CONSTRAINT fk_tournees_affectation FOREIGN KEY (jour_date, moto_id)
        REFERENCES affectations (jour_date, moto_id),
    CONSTRAINT fk_tournees_trajet FOREIGN KEY (depot_id, zone_id)
        REFERENCES distances_trajets (depot_id, zone_id),
    CONSTRAINT ck_tournee_dates   CHECK (fin_date > debut_date),
    CONSTRAINT ck_tournee_jour    CHECK (DATE(debut_date) = jour_date),
    CONSTRAINT ck_tournee_montants CHECK (recette >= 0 AND carburant >= 0),
    INDEX idx_tournees_jour_moto (jour_date, moto_id)
) ;
