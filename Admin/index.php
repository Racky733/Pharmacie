<?php
require '../config/connexion.php';
require '../includes/auth.php';
exigerRole('admin');
require '../includes/header.php';
?>
<h3>Espace administrateur</h3>
<p>Bienvenue <?= htmlspecialchars($_SESSION['nom']) ?>.</p>
<div class="list-group">
  <a href="pharmaciens.php" class="list-group-item list-group-item-action">Pharmaciens (créer un compte / ajouter une pharmacie)</a>
  <a href="pharmacies.php" class="list-group-item list-group-item-action">Pharmacies (catégories et médicaments)</a>
  <a href="categories.php" class="list-group-item list-group-item-action">Catégories communes</a>
  <a href="publier_pharmacie.php" class="list-group-item list-group-item-action">Publier la pharmacie de garde</a>
</div>
<?php require '../includes/footer.php'; ?>
