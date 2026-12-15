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
