
-- Versement du jour par moto, avec le livreur affecté ce jour-là
-- (LEFT JOIN : une affectation sans tournée a un versement de 0)
CREATE OR REPLACE VIEW v_versements_jour AS
SELECT
    a.jour_date,
    a.moto_id,
    a.livreur_id,
    COALESCE(SUM(t.recette), 0) AS versement
FROM affectations a
LEFT JOIN tournees t ON t.jour_date = a.jour_date AND t.moto_id = a.moto_id
GROUP BY a.jour_date, a.moto_id, a.livreur_id;
 
-- Salaire journalier de chaque livreur
-- (taux_applique / salaire = NULL si aucun taux ou minimum n'est défini pour ce jour)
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
    CASE WHEN vm.montant IS NULL OR ps.id IS NULL THEN NULL
         WHEN v.versement >= vm.montant THEN ps.taux_haut
         ELSE ps.taux_bas
    END AS taux_applique,
    CASE WHEN vm.montant IS NULL OR ps.id IS NULL THEN NULL
         WHEN v.versement >= vm.montant THEN ROUND(v.versement * ps.taux_haut / 100, 2)
         ELSE ROUND(v.versement * ps.taux_bas / 100, 2)
    END AS salaire
FROM v_versements_jour v
JOIN livreurs l ON l.id = v.livreur_id
JOIN motos m    ON m.id = v.moto_id
LEFT JOIN versements_minimums vm
       ON vm.moto_id = v.moto_id
      AND vm.effet_date = (SELECT MAX(x.effet_date) FROM versements_minimums x
                           WHERE x.moto_id = v.moto_id AND x.effet_date <= v.jour_date)
LEFT JOIN parametres_salaires ps
       ON ps.effet_date = (SELECT MAX(y.effet_date) FROM parametres_salaires y
                           WHERE y.effet_date <= v.jour_date);