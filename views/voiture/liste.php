<?php
/** @var array $voitures Déclaration pour Intelephense */
require_once __DIR__ . '/../layout/header.php'; 
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Catalogue des Voitures</h2>
    <a href="index.php?page=voiture&action=form" class="btn btn-primary">Ajouter une Voiture</a>
</div>

<form method="POST" action="index.php?page=voiture&action=liste" class="row g-3 mb-4">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Recherche par ID ou Désignation..." value="<?= isset($_POST['search']) ? htmlspecialchars($_POST['search']) : '' ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-dark">Rechercher</button>
    </div>
</form>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID Voiture</th>
            <th>Désignation</th>
            <th>Prix Unitaire</th>
            <th>Quantité en Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($voitures as $v): ?>
        <tr>
            <td><?= htmlspecialchars($v['idvoit']) ?></td>
            <td><?= htmlspecialchars($v['design']) ?></td>
            <td><?= number_format($v['prix'], 0, ',', '.') ?> Ariary</td>
            <td>
                <span class="badge <?= $v['nombre'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                    <?= htmlspecialchars($v['nombre']) ?> dispo(s)
                </span>
            </td>
            <td>
                <a href="index.php?page=voiture&action=form&idvoit=<?= $v['idvoit'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                <a href="index.php?page=voiture&action=delete&idvoit=<?= $v['idvoit'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce modèle ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>