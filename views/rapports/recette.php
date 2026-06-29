<?php
/** @var array $recettes Déclaration pour Intelephense */
require_once __DIR__ . '/../layout/header.php'; 
?>
<h2>Recette Cumulée sur les 6 Derniers Mois</h2>
<p class="text-muted">Visualisation globale des rentrées d'argent mensuelles.</p>

<table class="table table-striped mt-4 col-md-6">
    <thead class="table-dark">
        <tr>
            <th>Mois</th>
            <th>Total Accumulé (Ariary)</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($recettes)): ?>
            <tr><td colspan="2" class="text-center">Aucune vente enregistrée récemment.</td></tr>
        <?php else: ?>
            <?php foreach ($recettes as $r): ?>
            <tr>
                <td><strong><?= date('F Y', strtotime($r['mois'] . '-01')) ?></strong></td>
                <td class="text-success font-monospace fw-bold"><?= number_format($r['total_recette'], 0, ',', '.') ?> Ar</td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>