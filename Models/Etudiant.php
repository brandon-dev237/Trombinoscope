<?php

require_once 'Database.php';

class Etudiant
{

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM etudiants ORDER BY nom ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM etudiants WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO etudiants (nom, prenom, photo, description, promotion)
            VALUES (:nom, :prenom, :photo, :description, :promotion)
        ");
        $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;

        $stmt = $this->db->prepare("
            UPDATE etudiants 
            SET nom=:nom, prenom=:prenom, photo=:photo, description=:description, promotion=:promotion 
            WHERE id=:id
        ");
        $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM etudiants WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
    public function getByPromotion($promo)
    {
        $stmt = $this->db->prepare("
        SELECT * FROM etudiants 
        WHERE promotion = :promo 
        ORDER BY nom ASC
    ");
        $stmt->execute([':promo' => $promo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
