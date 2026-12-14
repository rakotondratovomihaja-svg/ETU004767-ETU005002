<?php
namespace App\Models;

use PDO;

class TestModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM etudiant WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function insert($nom,$prenom,$mail,$promo) {
        $sql = "INSERT INTO etudiant(nom,prenom,email,promo) VALUES (?,?,?,?)";
        $t = $this->db->prepare($sql);
        return $t->execute([$nom,$prenom,$mail,$promo]);
    }

    public function remove($id) {
        $sql = "DELETE FROM etudiant WHERE id = ?";
        $t = $this->db->prepare($sql);
        return $t->execute([$id]);
    }

    public function update($nom,$prenom,$mail,$promo) {
        $sql = "UPDATE etudiant SET nom = ?,prenom = ?,email = ?,promo = ?";
        $prepare = $this->db->prepare($sql);
        return $prepare->execute([$nom,$prenom,$mail,$promo]);
    }

    public function getMotos(): array {
        return $this->db->query('SELECT id, immatriculation, modele FROM motos ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMoto(int $id): ?array {
        $statement = $this->db->prepare('SELECT id, immatriculation, modele FROM motos WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}