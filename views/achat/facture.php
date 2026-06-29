<?php
/** @var array $facture Déclaration pour Intelephense */
require_once __DIR__ . '/../layout/header.php'; 
?>
<div class="card p-4 mx-auto" style="max-width: 700px; border: 2px solid #333;">
    <div class="text-end text-muted small">
        <strong>Date de facturation :</strong> <?= date('d M Y', strtotime($facture['date'])) ?>
    </div>
    <div class="mt-2">
        <h5><strong>Nom du Client :</strong> <?= htmlspecialchars($facture['client_nom']) ?></h5>
        <h5><strong>Contact :</strong> <?= htmlspecialchars($facture['client_contact']) ?></h5>
    </div>
    
    <table class="table table-bordered mt-4 text-center">
        <thead class="table-secondary">
            <tr>
                <th>Désignation</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($facture['voiture_design']) ?></td>
                <td><?= htmlspecialchars($facture['qte']) ?></td>
                <td><?= number_format($facture['pu'], 0, ',', '.') ?> Ar</td>
                <td><strong><?= number_format($facture['total'], 0, ',', '.') ?> Ar</strong></td>
            </tr>
            <tr>
                <td colspan="3" class="text-end"><strong>Total Général</strong></td>
                <td class="table-dark"><strong><?= number_format($facture['total'], 0, ',', '.') ?> Ar</strong></td>
            </tr>
        </tbody>
    </table>
    
    <div class="mt-3 bg-light p-3 border rounded-2">
        <strong>Facture <?= htmlspecialchars($facture['numachat']) ?></strong><br>
        <p class="mb-0 text-capitalize">
            <em>Arrêté par la présente facture à la somme de <?= $facture['total'] ?> Ariary.</em>
        </p>
    </div>
    
    <div class="mt-4 d-flex justify-content-between">
        <a href="index.php?page=achat&action=liste" class="btn btn-secondary">Retour aux achats</a>
        <a href="pdf/generate_facture.php?numAchat=<?= $facture['numachat'] ?>" target="_blank" class="btn btn-danger">Générer en PDF</a>
    </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>