<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
if (!$pharmacie) {
    die("Vous n'avez pas encore de pharmacie.");
}

require '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Stock - <?= htmlspecialchars($pharmacie['nom']) ?></h3>
  <a href="export_stock.php" class="btn btn-outline-success btn-sm">⬇ Export CSV</a>
</div>
<?php require '../includes/tableau_stock.php'; ?>
<?php require '../includes/footer.php'; ?>
