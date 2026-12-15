<?php
namespace App\Models;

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
        return $this->db->query('SELECT * FROM v_affectations_motos_livreurs')->fetchAll(PDO::FETCH_ASSOC);
    }
}