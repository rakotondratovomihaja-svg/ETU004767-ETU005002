<?php

namespace app\models;

use PDO;

class CooperativeModel
{
    private PDO $db;

    public function __construct ( PDO $db ) {
        $this->db = $db;
    }

    // ============================================================
    // METHODES EXISTANTES
    // ============================================================

    public function getMotos (): array {
        return $this->db->query(
            'SELECT id, immatriculation, modele
             FROM motos
             ORDER BY id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMoto ( int $id ): ?array {
        $statement = $this->db->prepare(
            'SELECT id, immatriculation, modele
             FROM motos
             WHERE id = ?'
        );

        $statement->execute([$id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getJournalMotoLivreur (): array {
        return $this->db->query(
            'SELECT *
             FROM v_affectations_motos_livreurs
             ORDER BY jour_date, immatriculation, tournee_id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBeneficeParMoto (): array {
        return $this->db->query(
            'SELECT *
             FROM v_benefice_par_moto
             ORDER BY total_benefice DESC, immatriculation'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBeneficeParJour (): array {
        return $this->db->query(
            'SELECT *
             FROM v_benefice_par_jour
             ORDER BY jour_date'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTourneesPlusRentablesParJour (): array {
        return $this->db->query(
            'SELECT *
             FROM v_tournees_plus_rentables_par_jour
             ORDER BY jour_date, tournee_id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============================================================
    // PARTIE 3 : SAISIE DES TOURNEES
    // ============================================================

    // Recuperer les motos et leurs livreurs pour une journee.
    public function getAffectationsParJour ( string $jourDate ): array {
        $sql = '
            SELECT
                a.moto_id,
                a.livreur_id,
                m.immatriculation,
                m.modele,
                l.nom,
                l.prenom
            FROM affectations a
            JOIN motos m ON m.id = a.moto_id
            JOIN livreurs l ON l.id = a.livreur_id
            WHERE a.jour_date = ?
              AND NOT EXISTS (
                  SELECT 1
                  FROM pannes p
                  WHERE p.moto_id = a.moto_id
                    AND a.jour_date BETWEEN p.debut_date AND p.fin_date
              )
            ORDER BY m.immatriculation
        ';

        $statement = $this->db->prepare($sql);
        $statement->execute([$jourDate]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // Recuperer tous les depots.
    public function getDepots (): array {
        return $this->db->query(
            'SELECT id, nom
             FROM depots
             ORDER BY nom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    // Recuperer toutes les zones de livraison.
    public function getZones (): array {
        return $this->db->query(
            'SELECT id, nom
             FROM zones_livraison
             ORDER BY nom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getPannes (): array {
        return $this->db->query(
            'SELECT p.id, p.moto_id, m.immatriculation, m.modele,
                    p.debut_date, p.fin_date, p.description
             FROM pannes p
             JOIN motos m ON m.id = p.moto_id
             ORDER BY p.debut_date DESC, p.id DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function panneChevauche ( int $motoId, string $debutDate, string $finDate ): bool {
        $statement = $this->db->prepare(
            'SELECT 1
             FROM pannes
             WHERE moto_id = ?
               AND debut_date <= ?
               AND fin_date >= ?'
        );
        $statement->execute([$motoId, $finDate, $debutDate]);
        return $statement->fetchColumn() !== false;
    }

    public function tourneeDansPeriode ( int $motoId, string $debutDate, string $finDate ): bool {
        $statement = $this->db->prepare(
            'SELECT 1
             FROM tournees
             WHERE moto_id = ?
               AND jour_date BETWEEN ? AND ?'
        );
        $statement->execute([$motoId, $debutDate, $finDate]);
        return $statement->fetchColumn() !== false;
    }

    public function insererPanne ( array $donnees ): bool {
        $statement = $this->db->prepare(
            'INSERT INTO pannes (moto_id, debut_date, fin_date, description)
             VALUES (?, ?, ?, ?)'
        );
        return $statement->execute([
            $donnees['moto_id'],
            $donnees['debut_date'],
            $donnees['fin_date'],
            $donnees['description']
        ]);
    }

    public function getMotosDisponibles ( string $jourDate ): array {
        $statement = $this->db->prepare(
            'SELECT m.id, m.immatriculation, m.modele
             FROM motos m
             WHERE NOT EXISTS (
                 SELECT 1
                 FROM pannes p
                 WHERE p.moto_id = m.id
                   AND ? BETWEEN p.debut_date AND p.fin_date
             )
             ORDER BY m.immatriculation'
        );
        $statement->execute([$jourDate]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTauxPannesParMois ( string $debutMois, string $finMois ): array {
        $statement = $this->db->prepare(
            'SELECT m.id, m.immatriculation, m.modele,
                    COALESCE(p.jours_panne, 0) AS jours_panne,
                    LEAST(COALESCE(p.jours_panne, 0), 25) AS jours_panne_retenus,
                    ROUND(LEAST(COALESCE(p.jours_panne, 0), 25) * 100.0 / 25, 2) AS taux_panne
             FROM motos m
             LEFT JOIN (
                 SELECT moto_id,
                        SUM(DATEDIFF(LEAST(fin_date, CAST(? AS DATE)), GREATEST(debut_date, CAST(? AS DATE))) + 1) AS jours_panne
                 FROM pannes
                 WHERE debut_date <= CAST(? AS DATE)
                   AND fin_date >= CAST(? AS DATE)
                 GROUP BY moto_id
             ) p ON p.moto_id = m.id
             ORDER BY m.immatriculation'
        );
        $statement->execute([$finMois, $debutMois, $finMois, $debutMois]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // Verifier si le trajet depot / zone existe.
    public function trajetExiste (
        int $depotId,
        int $zoneId
    ): bool {

        $statement = $this->db->prepare(
            'SELECT 1
            FROM distances_trajets
            WHERE depot_id = ?
            AND zone_id = ?'
        );

        $statement->execute([$depotId, $zoneId]);

        return $statement->fetchColumn() !== false;
    }


    // Enregistrer une nouvelle tournee.
    public function insererTournee ( array $donnees ): bool {
        $sql = '
            INSERT INTO tournees (
                jour_date,
                moto_id,
                depot_id,
                zone_id,
                debut_date,
                fin_date,
                recette,
                carburant
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            $donnees['jour_date'],
            $donnees['moto_id'],
            $donnees['depot_id'],
            $donnees['zone_id'],
            $donnees['debut_date'],
            $donnees['fin_date'],
            $donnees['recette'],
            $donnees['carburant']
        ]);
    }

        // ---------- Partie 6 : salaire des livreurs ----------
 
    // Salaire journalier de chaque livreur (vue v_salaires_livreurs_jour)
    public function getSalairesJournaliers(): array {
        return $this->db->query(
            'SELECT * FROM v_salaires_livreurs_jour ORDER BY jour_date, nom, prenom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    // Historique des pourcentages (le plus récent en premier)
    public function getParametresSalaires(): array {
        return $this->db->query(
            'SELECT id, taux_haut, taux_bas, effet_date FROM parametres_salaires ORDER BY effet_date DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    // Historique des versements minimums par moto
    public function getVersementsMinimums(): array {
        return $this->db->query(
            'SELECT vm.id, vm.moto_id, m.immatriculation, m.modele, vm.montant, vm.effet_date
             FROM versements_minimums vm
             JOIN motos m ON m.id = vm.moto_id
             ORDER BY vm.effet_date DESC, m.immatriculation'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    // Dernier jour pour lequel une affectation existe (les salaires de ces jours sont "figés")
    public function getDerniereDateActivite(): ?string {
        $date = $this->db->query('SELECT MAX(jour_date) FROM affectations')->fetchColumn();
        return $date ?: null;
    }
 
    // Ajoute (ou remplace, si la date d'effet existe déjà) les pourcentages
    public function enregistrerParametreSalaire(float $tauxHaut, float $tauxBas, string $effetDate): void {
        $statement = $this->db->prepare(
            'INSERT INTO parametres_salaires (taux_haut, taux_bas, effet_date) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE taux_haut = VALUES(taux_haut), taux_bas = VALUES(taux_bas)'
        );
        $statement->execute([$tauxHaut, $tauxBas, $effetDate]);
    }
 
    // Ajoute (ou remplace, si la date d'effet existe déjà) le versement minimum d'une moto
    public function enregistrerVersementMinimum(int $motoId, float $montant, string $effetDate): void {
        $statement = $this->db->prepare(
            'INSERT INTO versements_minimums (moto_id, montant, effet_date) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE montant = VALUES(montant)'
        );
        $statement->execute([$motoId, $montant, $effetDate]);
    }
}
