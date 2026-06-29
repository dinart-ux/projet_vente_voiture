<?php
/** 
 * @var array $clients 
 * @var array $voitures 
 * @var string|null $error 
 */
require_once __DIR__ . '/../layout/header.php'; 
?>
<h2>Nouvel Achat</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form action="index.php?page=achat&action=save" method="POST" class="col-md-6 mt-4">
    <div class="mb-3">
        <label class="form-label">Numéro d'Achat (Ex: N°02)</label>
        <input type="text" name="numAchat" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Client</label>
        <select name="idcli" class="form-select" required>
            <option value="">-- Choisir un client --</option>
            <?php foreach($clients as $c): ?>
                <option value="<?= $c['idcli'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Voiture</label>
        <select name="idvoit" class="form-select" required>
            <option value="">-- Sélectionner le modèle --</option>
            <?php foreach($voitures as $v): ?>
                <option value="<?= $v['idvoit'] ?>"><?= htmlspecialchars($v['Design']) ?> - (<?= $v['nombre'] ?> en stock)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Quantité</label>
        <input type="number" name="qte" class="form-control" min="1" value="1" required>
    </div>
    <button type="submit" class="btn btn-success">Valider l'Achat</button>
    <a href="index.php?page=achat&action=liste" class="btn btn-secondary">Retour</a>
</form>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>