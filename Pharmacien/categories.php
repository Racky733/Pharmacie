<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);
    $req = $pdo->prepare("SELECT 1 FROM categorie
                          WHERE LOWER(libelle) = LOWER(?) AND (id_pharmacien IS NULL OR id_pharmacien = ?)");
    $req->execute([$libelle, $_SESSION['id_user']]);

    if (mb_strlen($libelle) < 3) {
        $message = '<div class="alert alert-danger">Le nom de la catégorie doit faire au moins 3 caractères.</div>';
    } elseif ($req->fetch()) {
        $message = '<div class="alert alert-danger">Cette catégorie existe déjà.</div>';
    } else {
        $req = $pdo->prepare("INSERT INTO categorie (libelle, id_pharmacien) VALUES (?, ?)");
        $req->execute([$libelle, $_SESSION['id_user']]);
        $message = '<div class="alert alert-success">Catégorie « ' . htmlspecialchars($libelle) . ' » ajoutée.</div>';
    }
}

$req = $pdo->prepare("SELECT c.libelle, c.id_pharmacien, COUNT(m.id_medicament) AS nb
                      FROM categorie c
                      LEFT JOIN medicament m ON m.id_categorie = c.id_categorie AND m.id_pharmacie = ?
                      WHERE c.id_pharmacien IS NULL OR c.id_pharmacien = ?
                      GROUP BY c.id_categorie, c.libelle, c.id_pharmacien
                      ORDER BY c.libelle");
$req->execute([$pharmacie['id_pharmacie'] ?? 0, $_SESSION['id_user']]);
$categories = $req->fetchAll();

require '../includes/header.php';
?>
<h3>Mes catégories</h3>
<p class="text-muted">Les catégories que vous créez ne sont visibles que par vous et vos agents.</p>
<?= $message ?>
<form method="post" class="card card-body mb-4">
  <h5>Ajouter une catégorie</h5>
  <input name="libelle" class="form-control mb-3" placeholder="Exemple : Antiseptique" required minlength="3">
  <button class="btn btn-success">Ajouter</button>
</form>

<div class="table-responsive">
<table class="table">
  <tr><th>Catégorie</th><th>Type</th><th>Médicaments dans ma pharmacie</th></tr>
  <?php foreach ($categories as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['libelle']) ?></td>
    <td><?= $c['id_pharmacien'] === null ? 'Commune' : 'Créée par moi' ?></td>
    <td><?= $c['nb'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
