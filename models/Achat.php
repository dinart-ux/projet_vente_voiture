<?php
require_once __DIR__ . '/../config/database.php';

class Achat {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $sql = "SELECT a.*, c.nom as client_nom, v.Design as voiture_design 
                FROM ACHAT a 
                JOIN CLIENT c ON a.idcli = c.idcli 
                JOIN VOITURE v ON a.idvoit = v.idvoit 
                ORDER BY a.date DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getByDates($dateDebut, $dateFin) {
        $stmt = $this->db->prepare("SELECT a.*, c.nom as client_nom, v.Design as voiture_design 
                                    FROM ACHAT a 
                                    JOIN CLIENT c ON a.idcli = c.idcli 
                                    JOIN VOITURE v ON a.idvoit = v.idvoit 
                                    WHERE a.date BETWEEN ? AND ? 
                                    ORDER BY a.date ASC");
        $stmt->execute([$dateDebut, $dateFin]);
        return $stmt->fetchAll();
    }

    public function create($numAchat, $idcli, $idvoit, $date, $qte) {
        try {
            $this->db->beginTransaction();

            $stmtVoit = $this->db->prepare("SELECT nombre FROM VOITURE WHERE idvoit = ?");
            $stmtVoit->execute([$idvoit]);
            $voit = $stmtVoit->fetch();

            if (!$voit || $voit['nombre'] < $qte) {
                throw new Exception("Stock insuffisant ! Seul(e)s " . ($voit['nombre'] ?? 0) . " articles disponibles.");
            }

            $stmt = $this->db->prepare("INSERT INTO ACHAT (numAchat, idcli, idvoit, date, qte) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$numAchat, $idcli, $idvoit, $date, $qte]);

            $stmtUp = $this->db->prepare("UPDATE VOITURE SET nombre = nombre - ? WHERE idvoit = ?");
            $stmtUp->execute([$qte, $idvoit]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getFactureDetails($numachat) {
        $sql = "SELECT a.numachat, a.date, c.nom as client_nom, c.contact as client_contact, 
                       v.Design as voiture_design, a.qte, v.prix as pu, (a.qte * v.prix) as total
                FROM ACHAT a
                JOIN CLIENT c ON a.idcli = c.idcli
                JOIN VOITURE v ON a.idvoit = v.idvoit
                WHERE a.numachat = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$numachat]);
        return $stmt->fetch();
    }

    public function getMonthlyRevenue() {
        $sql = "SELECT DATE_FORMAT(a.date, '%Y-%m') as mois, SUM(a.qte * v.prix) as total_recette
                FROM ACHAT a
                JOIN VOITURE v ON a.idvoit = v.idvoit
                WHERE a.date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(a.date, '%Y-%m')
                ORDER BY mois DESC";
        return $this->db->query($sql)->fetchAll();
    }
}