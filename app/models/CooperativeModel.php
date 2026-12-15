<?php
namespace app\models;

use PDO;

class CooperativeModel
{
    public function __construct(private PDO $db) {}

    public function getMotos(): array {
        return $this->db->query('SELECT id, immatriculation, modele FROM motos ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMoto(int $id): ?array {
        $statement = $this->db->prepare('SELECT id, immatriculation, modele FROM motos WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getJournalMotoLivreur(): array {
        return $this->db->query(
            'SELECT * FROM v_affectations_motos_livreurs
             ORDER BY jour_date, immatriculation, tournee_id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    // Q2 : total du bénéfice par moto (vue v_benefice_par_moto)
    public function getBeneficeParMoto(): array {
        return $this->db->query(
            'SELECT * FROM v_benefice_par_moto ORDER BY total_benefice DESC, immatriculation'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    // Q3 : total du bénéfice par jour (vue v_benefice_par_jour)
    public function getBeneficeParJour(): array {
        return $this->db->query(
            'SELECT * FROM v_benefice_par_jour ORDER BY jour_date'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
 
    // Q4 : tournées les plus rentables par jour (vue v_tournees_plus_rentables_par_jour)
    public function getTourneesPlusRentablesParJour(): array {
        return $this->db->query(
            'SELECT * FROM v_tournees_plus_rentables_par_jour ORDER BY jour_date, tournee_id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}