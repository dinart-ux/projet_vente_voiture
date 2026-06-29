<?php
require_once __DIR__ . '/../config/database.php';

class Voiture {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM VOITURE");
        return $stmt->fetchAll();
    }

    public function getById($idvoit) {
        $stmt = $this->db->prepare("SELECT * FROM VOITURE WHERE idvoit = ?");
        $stmt->execute([$idvoit]);
        return $stmt->fetch();
    }

    public function search($search) {
        $stmt = $this->db->prepare("SELECT * FROM VOITURE WHERE idvoit LIKE ? OR Design LIKE ?");
        $searchParam = "%" . $search . "%";
        $stmt->execute([$searchParam, $searchParam]);
        return $stmt->fetchAll();
    }

    public function create($idvoit, $Design, $prix, $nombre) {
        $stmt = $this->db->prepare("INSERT INTO VOITURE (idvoit, Design, prix, nombre) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$idvoit, $Design, $prix, $nombre]);
    }

    public function update($idvoit, $Design, $prix, $nombre) {
        $stmt = $this->db->prepare("UPDATE VOITURE SET Design = ?, prix = ?, nombre = ? WHERE idvoit = ?");
        return $stmt->execute([$Design, $prix, $nombre, $idvoit]);
    }

    public function delete($idvoit) {
        $stmt = $this->db->prepare("DELETE FROM VOITURE WHERE idvoit = ?");
        return $stmt->execute([$idvoit]);
    }
}