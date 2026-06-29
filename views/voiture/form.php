<?php
/** @var array|null $voiture Déclaration pour éliminer l'erreur Intelephense */
require_once __DIR__ . '/../layout/header.php'; 
?>
<h2><?= $voiture ? 'Modifier' : 'Ajouter' ?> une Voiture</h2>
<form action="index.php?page=voiture&action=save" method="POST" class="col-md-6 mt-4">
    <input type="hidden" name="is_edit" value="<?= $voiture ? '1' : '0' ?>">
    <div class="mb-3">
        <label class="form-label">ID Voiture</label>
        <input type="text" name="idvoit" class="form-control" value="<?= $voiture ? htmlspecialchars($voiture['idvoit']) : '' ?>" <?= $voiture ? 'readonly' : 'required' ?>>
    </div>
    <div class="mb-3">
        <label class="form-label">Désignation</label>
        <input type="text" name="Design" class="form-control" value="<?= $voiture ? htmlspecialchars($voiture['Design']) : '' ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Prix (Ariary)</label>
        <input type="number" name="prix" class="form-control" value="<?= $voiture ? htmlspecialchars($voiture['prix']) : '' ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Quantité Initiale</label>
        <input type="number" name="nombre" class="form-control" value="<?= $voiture ? htmlspecialchars($voiture['nombre']) : '' ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="index.php?page=voiture&action=liste" class="btn btn-secondary">Annuler</a>
</form>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>