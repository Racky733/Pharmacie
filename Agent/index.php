<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('agent');

$pharmacie = maPharmacie($pdo);   // la pharmacie de mon pharmacien
$garde = gardeActuelle($pdo);

require '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Espace agent</h3>
  <a href="vente.php" class="btn btn-success">🛒 Enregistrer une vente</a>
</div>

<?php require '../includes/bloc_garde.php'; ?>

<?php if ($pharmacie): ?>
  <p>Pharmacie : <b><?= htmlspecialchars($pharmacie['nom']) ?></b></p>
  <?php require '../includes/tableau_stock.php'; ?>
<?php else: ?>
  <div class="alert alert-warning">Votre pharmacien n'a pas encore de pharmacie.</div>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>
