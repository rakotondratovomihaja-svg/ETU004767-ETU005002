CREATE OR REPLACE VIEW v_affectations_motos_livreurs AS SELECT jour_date,immatriculation,modele,nom,prenom,telephone
FROM affectations JOIN livreurs ON livreurs.id = affectations.livreur_id
JOIN motos ON affectations.moto_id = motos.id ORDER BY jour_date ASC;