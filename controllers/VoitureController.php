<?php
// controllers/VoitureController.php
require_once __DIR__ . '/../models/Voiture.php';

class VoitureController {
    private $model;

    public function __construct() {
        $this->model = new Voiture();
    }

    public function liste() {
        $search = isset($_POST['search']) ? $_POST['search'] : '';
        if (!empty($search)) {
            $voitures = $this->model->search($search);
        } else {
            $voitures = $this->model->getAll();
        }
        require_once __DIR__ . '/../views/voiture/liste.php';
    }

    public function form() {
        $voiture = null;
        if (isset($_GET['idvoit'])) {
            $voiture = $this->model->getById($_GET['idvoit']);
        }
        require_once __DIR__ . '/../views/voiture/form.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idvoit = $_POST['idvoit'];
            $Design = $_POST['Design'];
            $prix = intval($_POST['prix']);
            $nombre = intval($_POST['nombre']);

            $isEdit = isset($_POST['is_edit']) && $_POST['is_edit'] == '1';

            if ($isEdit) {
                $this->model->update($idvoit, $Design, $prix, $nombre);
            } else {
                $this->model->create($idvoit, $Design, $prix, $nombre);
            }
            header('Location: index.php?page=voiture&action=liste');
            exit;
        }
    }

    public function delete() {
        if (isset($_GET['idvoit'])) {
            $this->model->delete($_GET['idvoit']);
        }
        header('Location: index.php?page=voiture&action=liste');
        exit;
    }
}