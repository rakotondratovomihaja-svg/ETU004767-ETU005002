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



CREATE TABLE moto (
    id_moto          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    immatriculation  VARCHAR(20)  NOT NULL,
    modele           VARCHAR(60)  NOT NULL,
    CONSTRAINT pk_moto PRIMARY KEY (id_moto),
    CONSTRAINT uq_moto_immatriculation UNIQUE (immatriculation)
) ;

-- Livreurs
CREATE TABLE livreur (
    id_livreur  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom         VARCHAR(60)  NOT NULL,
    prenom      VARCHAR(60)  NOT NULL,
    telephone   VARCHAR(20)  NULL,
    CONSTRAINT pk_livreur PRIMARY KEY (id_livreur)
) ;

-- Dépôts de départ (point A)
CREATE TABLE depot (
    id_depot  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom       VARCHAR(80)  NOT NULL,
    CONSTRAINT pk_depot PRIMARY KEY (id_depot),
    CONSTRAINT uq_depot_nom UNIQUE (nom)
) ;

-- Zones de livraison (point B)
CREATE TABLE zone_livraison (
    id_zone  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom      VARCHAR(80)  NOT NULL,
    CONSTRAINT pk_zone_livraison PRIMARY KEY (id_zone),
    CONSTRAINT uq_zone_livraison_nom UNIQUE (nom)
) ;

-- Distance connue à l'avance pour chaque couple (dépôt, zone)
CREATE TABLE distance_trajet (
    id_depot     INT UNSIGNED  NOT NULL,
    id_zone      INT UNSIGNED  NOT NULL,
    distance_km  DECIMAL(6,2)  NOT NULL COMMENT 'Distance totale aller + retour',
    CONSTRAINT pk_distance_trajet PRIMARY KEY (id_depot, id_zone),
    CONSTRAINT fk_distance_depot FOREIGN KEY (id_depot) REFERENCES depot (id_depot),
    CONSTRAINT fk_distance_zone  FOREIGN KEY (id_zone)  REFERENCES zone_livraison (id_zone),
    CONSTRAINT ck_distance_positive CHECK (distance_km > 0)
) ;

-- =====================================================================
--  2. PARAMETRES HISTORISES (salaire)
-- =====================================================================

CREATE TABLE parametre_salaire (
    id_parametre  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    taux_haut     DECIMAL(5,2)  NOT NULL COMMENT '% si versement >= versement minimum',
    taux_bas      DECIMAL(5,2)  NOT NULL COMMENT '% si versement <  versement minimum',
    date_effet    DATE          NOT NULL,
    CONSTRAINT pk_parametre_salaire PRIMARY KEY (id_parametre),
    CONSTRAINT uq_parametre_date_effet UNIQUE (date_effet),
    CONSTRAINT ck_parametre_taux CHECK (
        taux_bas >= 0 AND taux_haut <= 100 AND taux_bas <= taux_haut
    )
) ;

-- Versement minimum par moto, également historisé.
CREATE TABLE versement_minimum (
    id_versement_min  INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    id_moto           INT UNSIGNED   NOT NULL,
    montant           DECIMAL(12,2)  NOT NULL,
    date_effet        DATE           NOT NULL,
    CONSTRAINT pk_versement_minimum PRIMARY KEY (id_versement_min),
    CONSTRAINT uq_versement_moto_date UNIQUE (id_moto, date_effet),
    CONSTRAINT fk_versement_moto FOREIGN KEY (id_moto) REFERENCES moto (id_moto),
    CONSTRAINT ck_versement_montant CHECK (montant >= 0)
) ;

-- =====================================================================
--  3. PANNES
-- =====================================================================

-- Période d'immobilisation d'une moto (jours inclus, date_fin comprise).
CREATE TABLE panne (
    id_panne     INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    id_moto      INT UNSIGNED  NOT NULL,
    date_debut   DATE          NOT NULL,
    date_fin     DATE          NOT NULL,
    description  VARCHAR(255)  NULL,
    CONSTRAINT pk_panne PRIMARY KEY (id_panne),
    CONSTRAINT fk_panne_moto FOREIGN KEY (id_moto) REFERENCES moto (id_moto),
    CONSTRAINT ck_panne_dates CHECK (date_fin >= date_debut),
    INDEX idx_panne_moto_dates (id_moto, date_debut, date_fin)
) ;

-- =====================================================================
--  4. ACTIVITE
-- =====================================================================

-- Affectation du jour : quel livreur conduit quelle moto ce jour-là.
CREATE TABLE affectation (
    id_affectation  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    date_jour       DATE         NOT NULL,
    id_moto         INT UNSIGNED NOT NULL,
    id_livreur      INT UNSIGNED NOT NULL,
    CONSTRAINT pk_affectation PRIMARY KEY (id_affectation),
    CONSTRAINT uq_affectation_moto_jour    UNIQUE (date_jour, id_moto),     -- R2
    CONSTRAINT uq_affectation_livreur_jour UNIQUE (date_jour, id_livreur),  -- R1
    CONSTRAINT fk_affectation_moto    FOREIGN KEY (id_moto)    REFERENCES moto (id_moto),
    CONSTRAINT fk_affectation_livreur FOREIGN KEY (id_livreur) REFERENCES livreur (id_livreur)
) ;

-- Tournée : un départ du dépôt vers une zone (aller) puis retour au dépôt.
-- Le livreur n'est pas stocké ici : il est déduit de l'affectation
-- (date_jour, id_moto), ce qui évite toute incohérence.
CREATE TABLE tournee (
    id_tournee   INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    date_jour    DATE           NOT NULL,
    id_moto      INT UNSIGNED   NOT NULL,
    id_depot     INT UNSIGNED   NOT NULL,
    id_zone      INT UNSIGNED   NOT NULL,
    date_debut   DATETIME       NOT NULL,
    date_fin     DATETIME       NOT NULL,
    recette      DECIMAL(12,2)  NOT NULL ,
    carburant    DECIMAL(12,2)  NOT NULL ,
    CONSTRAINT pk_tournee PRIMARY KEY (id_tournee),
    CONSTRAINT fk_tournee_affectation FOREIGN KEY (date_jour, id_moto)
        REFERENCES affectation (date_jour, id_moto),
    CONSTRAINT fk_tournee_trajet FOREIGN KEY (id_depot, id_zone)
        REFERENCES distance_trajet (id_depot, id_zone),
    CONSTRAINT ck_tournee_dates   CHECK (date_fin > date_debut),
    CONSTRAINT ck_tournee_jour    CHECK (DATE(date_debut) = date_jour),
    CONSTRAINT ck_tournee_montants CHECK (recette >= 0 AND carburant >= 0),
    INDEX idx_tournee_jour_moto (date_jour, id_moto)
) ;
