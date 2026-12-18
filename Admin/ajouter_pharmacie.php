<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('admin');

$id_pharmacien = (int) ($_GET['id_pharmacien'] ?? 0);

$req = $pdo->prepare("SELECT * FROM utilisateur WHERE id_user = ? AND role = 'pharmacien'");
$req->execute([$id_pharmacien]);
$pharmacien = $req->fetch();
if (!$pharmacien) {
    die('Pharmacien introuvable.');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = verifierPharmacie($_POST);
    if ($erreurs) {
        $message = afficherErreurs($erreurs);
    } else {
        try {
            $req = $pdo->prepare("INSERT INTO pharmacie (nom, adresse, telephone, fax, email, id_admin, id_pharmacien)
                                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            $req->execute([
                trim($_POST['nom']), $_POST['adresse'], $_POST['telephone'], $_POST['fax'], $_POST['email'],
                $_SESSION['id_user'],
                $id_pharmacien
            ]);
            $message = '<div class="alert alert-success">Pharmacie ajoutée.</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Une pharmacie porte déjà ce nom.</div>';
        }
    }
}

require '../includes/header.php';
?>
<h3>Ajouter une pharmacie</h3>
<p>Propriétaire : <b><?= htmlspecialchars($pharmacien['prenom'] . ' ' . $pharmacien['nom']) ?></b></p>
<?= $message ?>

<form method="post" class="card card-body">
  <input name="nom" class="form-control mb-2" placeholder="Nom de la pharmacie" required>
  <input name="adresse" class="form-control mb-2" placeholder="Adresse" required>
  <input name="telephone" pattern="(7[05678]|33)[0-9]{7}" title="9 chiffres, ex : 771234567" class="form-control mb-2" placeholder="Téléphone">
  <input name="fax" pattern="(7[05678]|33)[0-9]{7}" title="9 chiffres" class="form-control mb-2" placeholder="Fax">
  <input type="email" name="email" class="form-control mb-2" placeholder="Email">
  <button class="btn btn-success">Enregistrer</button>
</form>
<a href="pharmaciens.php" class="d-block mt-3">← Retour aux pharmaciens</a>
<?php require '../includes/footer.php'; ?>
