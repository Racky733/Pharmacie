<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
if (!$pharmacie) {
    die("Vous n'avez pas encore de pharmacie. Demandez à l'administrateur.");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = verifierMedicament($_POST);
    if ($erreurs) {
        $message = afficherErreurs($erreurs);
    } else {
        $nom      = trim($_POST['nom']);
        $quantite = (int) $_POST['quantite'];
        $id_cat   = (int) $_POST['id_categorie'];

        $req = $pdo->prepare("SELECT id_medicament FROM medicament
                              WHERE nom = ? AND id_categorie = ? AND id_pharmacie = ?");
        $req->execute([$nom, $id_cat, $pharmacie['id_pharmacie']]);
        $existant = $req->fetch();

        if ($existant) {
            $req = $pdo->prepare("UPDATE medicament SET quantite = quantite + ?, prix = ? WHERE id_medicament = ?");
            $req->execute([$quantite, $_POST['prix'], $existant['id_medicament']]);
            $message = '<div class="alert alert-success">Stock mis à jour (+' . $quantite . ').</div>';
        } else {
            $req = $pdo->prepare("INSERT INTO medicament
                  (nom, prix, date_fabrication, date_expiration, quantite, id_categorie, id_pharmacie)
                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            $req->execute([
                $nom, $_POST['prix'],
                $_POST['date_fabrication'] ?: null,
                $_POST['date_expiration'] ?: null,
                $quantite, $id_cat, $pharmacie['id_pharmacie']
            ]);
            $message = '<div class="alert alert-success">Médicament ajouté.</div>';
        }
    }
}

$categories = $pdo->query("SELECT * FROM categorie ORDER BY libelle")->fetchAll();

require '../includes/header.php';
?>
<h3>Ajouter des médicaments</h3>
<p class="text-muted">Si le médicament existe déjà, la quantité est ajoutée au stock.</p>
<?= $message ?>
<form method="post" class="card card-body">
  <div class="row g-2">
    <div class="col-md-6"><input name="nom" class="form-control" placeholder="Nom du médicament" required></div>
    <div class="col-md-6">
      <select name="id_categorie" class="form-select" required>
        <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id_categorie'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6"><input type="number" step="0.01" min="0" name="prix" class="form-control" placeholder="Prix (F CFA)" required></div>
    <div class="col-md-6"><input type="number" min="1" name="quantite" class="form-control" placeholder="Quantité achetée" required></div>
    <div class="col-md-6"><label class="small">Date de fabrication</label><input type="date" name="date_fabrication" class="form-control"></div>
    <div class="col-md-6"><label class="small">Date d'expiration</label><input type="date" name="date_expiration" class="form-control"></div>
  </div>
  <button class="btn btn-success mt-3">Enregistrer</button>
</form>
<?php require '../includes/footer.php'; ?>
