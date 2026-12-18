<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
$garde = gardeActuelle($pdo);

$stockFaible = [];
$bientotPerimes = [];
if ($pharmacie) {
    $req = $pdo->prepare("SELECT nom, quantite FROM medicament
                          WHERE id_pharmacie = ? AND quantite < 5
                          ORDER BY quantite");
    $req->execute([$pharmacie['id_pharmacie']]);
    $stockFaible = $req->fetchAll();

    $req = $pdo->prepare("SELECT nom, date_expiration FROM medicament
                          WHERE id_pharmacie = ? AND quantite > 0
                            AND date_expiration <= CURRENT_DATE + 30
                          ORDER BY date_expiration");
    $req->execute([$pharmacie['id_pharmacie']]);
    $bientotPerimes = $req->fetchAll();
}

require '../includes/header.php';
?>
<h3>Espace pharmacien</h3>
<?php if ($pharmacie): ?>
  <p>Ma pharmacie : <b><?= htmlspecialchars($pharmacie['nom']) ?></b></p>
<?php else: ?>
  <div class="alert alert-warning">L'administrateur ne vous a pas encore attribué de pharmacie.</div>
<?php endif; ?>

<?php if ($stockFaible): ?>
<div class="alert alert-danger">
  <b>Stock faible (moins de 5) : à commander</b><br>
  <?php foreach ($stockFaible as $m): ?>
    <?= htmlspecialchars($m['nom']) ?> : <?= $m['quantite'] ?> restant(s)<br>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($bientotPerimes): ?>
<div class="alert alert-warning">
  <b>Périmés ou bientôt périmés (30 jours)</b><br>
  <?php foreach ($bientotPerimes as $m): ?>
    <?= htmlspecialchars($m['nom']) ?> : <?= $m['date_expiration'] < date('Y-m-d') ? 'périmé depuis le' : 'expire le' ?> <?= date('d/m/Y', strtotime($m['date_expiration'])) ?><br>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require '../includes/bloc_garde.php'; ?>

<div class="list-group">
  <a href="agents.php" class="list-group-item list-group-item-action">Mes agents</a>
  <a href="categories.php" class="list-group-item list-group-item-action">Mes catégories</a>
  <a href="ajouter_medicaments.php" class="list-group-item list-group-item-action">Ajouter des médicaments (approvisionnement)</a>
  <a href="stock.php" class="list-group-item list-group-item-action">Consulter le stock</a>
  <a href="ventes.php" class="list-group-item list-group-item-action">Ventes de ma pharmacie (et export CSV)</a>
</div>
<?php require '../includes/footer.php'; ?>
