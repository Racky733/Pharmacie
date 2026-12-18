<?php
require '../config/connexion.php';
require '../includes/auth.php';
exigerRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);
    $req = $pdo->prepare("SELECT 1 FROM categorie WHERE LOWER(libelle) = LOWER(?) AND id_pharmacien IS NULL");
    $req->execute([$libelle]);

    if (mb_strlen($libelle) < 3) {
        $message = '<div class="alert alert-danger">Le nom de la catégorie doit faire au moins 3 caractères.</div>';
    } elseif ($req->fetch()) {
        $message = '<div class="alert alert-danger">Cette catégorie commune existe déjà.</div>';
    } else {
        $req = $pdo->prepare("INSERT INTO categorie (libelle, id_pharmacien) VALUES (?, NULL)");
        $req->execute([$libelle]);
        $message = '<div class="alert alert-success">Catégorie commune « ' . htmlspecialchars($libelle) . ' » ajoutée.</div>';
    }
}

$categories = $pdo->query("SELECT c.libelle, COUNT(m.id_medicament) AS nb
                           FROM categorie c
                           LEFT JOIN medicament m ON m.id_categorie = c.id_categorie
                           WHERE c.id_pharmacien IS NULL
                           GROUP BY c.id_categorie, c.libelle
                           ORDER BY c.libelle")->fetchAll();

require '../includes/header.php';
?>
<h3>Catégories communes</h3>
<p class="text-muted">Les catégories créées ici sont visibles par toutes les pharmacies.</p>
<?= $message ?>
<form method="post" class="card card-body mb-4">
  <h5>Ajouter une catégorie commune</h5>
  <input name="libelle" class="form-control mb-3" placeholder="Exemple : Antiseptique" required minlength="3">
  <button class="btn btn-success">Ajouter</button>
</form>

<div class="table-responsive">
<table class="table">
  <tr><th>Catégorie</th><th>Médicaments (toutes pharmacies)</th></tr>
  <?php foreach ($categories as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['libelle']) ?></td>
    <td><?= $c['nb'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
