<?php
/** @var array $achats */
require_once __DIR__ . '/../layout/header.php'; 
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Historique des Achats / Ventes</h2>
    <a href="index.php?page=achat&action=form" class="btn btn-primary">Enregistrer un Achat</a>
</div>

<!-- Filtr dates -->
<form method="POST" action="index.php?page=achat&action=liste" class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="date" name="date_debut" class="form-control" value="<?= isset($_POST['date_debut']) ? htmlspecialchars($_POST['date_debut']) : '' ?>">
    </div>
    <div class="col-md-3">
        <input type="date" name="date_fin" class="form-control" value="<?= isset($_POST['date_fin']) ? htmlspecialchars($_POST['date_fin']) : '' ?>">
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-info text-white">Filtrer par Date</button>
        <a href="index.php?page=achat&action=liste" class="btn btn-secondary">Réinitialiser</a>
    </div>
</form>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>N° Achat</th>
            <th>Client</th>
            <th>Voiture</th>
            <th>Date</th>
            <th>Quantité</th>
            <th>Facture</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($achats) && is_array($achats)): ?>
            <?php foreach ($achats as $a): ?>
            <?php 
                $numAchat = isset($a['numAchat']) ? $a['numAchat'] : (isset($a['numachat']) ? $a['numachat'] : '');
                $client   = isset($a['client_nom']) ? $a['client_nom'] : (isset($a['idcli']) ? $a['idcli'] : '');
                $voiture  = isset($a['voiture_design']) ? $a['voiture_design'] : (isset($a['idvoit']) ? $a['idvoit'] : '');
                $date     = isset($a['date']) ? date('d/m/Y', strtotime($a['date'])) : '';
                $qte      = isset($a['qte']) ? $a['qte'] : '';
                
                $lienFacture = '';
                if (!empty($numAchat)) {
                    $url = "index.php?page=achat&action=facture&numAchat=" . urlencode($numAchat);
                    $lienFacture = '<a href="' . $url . '" class="btn btn-sm btn-dark">Voir la Facture</a>';
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($numAchat) ?></td>
                <td><?= htmlspecialchars($client) ?></td>
                <td><?= htmlspecialchars($voiture) ?></td>
                <td><?= htmlspecialchars($date) ?></td>
                <td><?= htmlspecialchars($qte) ?></td>
                <td><?= $lienFacture ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center text-muted">Aucun achat enregistré.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>