<?php
// controllers/AchatController.php
require_once __DIR__ . '/../models/Achat.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Voiture.php';

class AchatController {
    private $model;

    public function __construct() {
        $this->model = new Achat();
    }

    public function liste() {
        $dateDebut = isset($_POST['date_debut']) ? $_POST['date_debut'] : '';
        $dateFin = isset($_POST['date_fin']) ? $_POST['date_fin'] : '';

        if (!empty($dateDebut) && !empty($dateFin)) {
            $achats = $this->model->getByDates($dateDebut, $dateFin);
        } else {
            $achats = $this->model->getAll();
        }
        require_once __DIR__ . '/../views/achat/liste.php';
    }

    public function form() {
        $clientM = new Client();
        $voitureM = new Voiture();
        
        $clients = $clientM->getAll();
        $voitures = $voitureM->getAll();
        
        require_once __DIR__ . '/../views/achat/form.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $numAchat = $_POST['numAchat'];
            $idcli = $_POST['idcli'];
            $idvoit = $_POST['idvoit'];
            $date = $_POST['date'];
            $qte = intval($_POST['qte']);

            try {
                $this->model->create($numAchat, $idcli, $idvoit, $date, $qte);
                header('Location: index.php?page=achat&action=liste');
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
                $clientM = new Client();
                $voitureM = new Voiture();
                $clients = $clientM->getAll();
                $voitures = $voitureM->getAll();
                require_once __DIR__ . '/../views/achat/form.php';
            }
        }
    }

    public function facture() {
        if (isset($_GET['numAchat'])) {
            $facture = $this->model->getFactureDetails($_GET['numAchat']);
            require_once __DIR__ . '/../views/achat/facture.php';
        } else {
            header('Location: index.php?page=achat&action=liste');
            exit;
        }
    }
}