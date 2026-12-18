<?php
require '../config/connexion.php';
require '../includes/auth.php';
exigerRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    $pdo->exec("UPDATE pharmacie SET garde = false");
    $req = $pdo->prepare("UPDATE pharmacie SET garde = true WHERE id_pharmacie = ?");
    $req->execute([(int) $_POST['id_pharmacie']]);
    $pdo->commit();
    $message = '<div class="alert alert-success">Garde publiée ! Elle apparaît sur l\'accueil.</div>';
}

$pharmacies = $pdo->query("SELECT id_pharmacie, nom, garde FROM pharmacie ORDER BY nom")->fetchAll();

require '../includes/header.php';
?>
<h3>Publier la pharmacie de garde</h3>
<?= $message ?>
<form method="post" class="card card-body">
  <select name="id_pharmacie" class="form-select mb-3" required>
    <?php foreach ($pharmacies as $p): ?>
      <option value="<?= $p['id_pharmacie'] ?>" <?= $p['garde'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($p['nom']) ?><?= $p['garde'] ? ' (de garde actuellement)' : '' ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-success">Publier</button>
</form>
<?php require '../includes/footer.php'; ?>
