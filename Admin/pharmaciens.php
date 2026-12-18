<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $erreurs = verifierUtilisateur($_POST);
    if ($erreurs) {
        $message = afficherErreurs($erreurs);
    } else {

        $hash = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

        try {

            $req = $pdo->prepare("INSERT INTO utilisateur
                  (nom, prenom, adresse, telephone, email, login, mot_de_passe, role, id_createur)
                  VALUES (?, ?, ?, ?, ?, ?, ?, 'pharmacien', ?)");
            $req->execute([
                $_POST['nom'], $_POST['prenom'], $_POST['adresse'], $_POST['telephone'],
                $_POST['email'] ?: null,
                $_POST['login'], $hash, $_SESSION['id_user']
            ]);
            $message = '<div class="alert alert-success">Pharmacien créé.</div>';
        } catch (PDOException $e) {

            $message = '<div class="alert alert-danger">Erreur : ce login ou cet email existe déjà.</div>';
        }
    }
}

$pharmaciens = $pdo->query("SELECT * FROM utilisateur WHERE role = 'pharmacien' ORDER BY nom")->fetchAll();

require '../includes/header.php';
?>
<h3>Pharmaciens</h3>
<?= $message ?>

<form method="post" class="card card-body mb-4">
  <h5>Créer un compte pharmacien</h5>
  <div class="row g-2">
    <div class="col-md-6"><input name="prenom" class="form-control" placeholder="Prénom" required></div>
    <div class="col-md-6"><input name="nom" class="form-control" placeholder="Nom" required></div>
    <div class="col-md-6"><input name="adresse" class="form-control" placeholder="Adresse"></div>
    <div class="col-md-6"><input name="telephone" pattern="(7[05678]|33)[0-9]{7}" title="9 chiffres, ex : 771234567" class="form-control" placeholder="Téléphone"></div>
    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email"></div>
    <div class="col-md-6"><input name="login" class="form-control" placeholder="Login" required></div>
    <div class="col-md-6"><input type="password" minlength="6" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required></div>
  </div>
  <button class="btn btn-success mt-3">Créer</button>
</form>

<div class="table-responsive">
<table class="table table-striped bg-white">
  <tr><th>Nom</th><th>Téléphone</th><th>Login</th><th>Action</th></tr>
  <?php foreach ($pharmaciens as $ph): ?>
  <tr>
    <td><?= htmlspecialchars($ph['prenom'] . ' ' . $ph['nom']) ?></td>
    <td><?= htmlspecialchars($ph['telephone']) ?></td>
    <td><?= htmlspecialchars($ph['login']) ?></td>
    <td><a class="btn btn-sm btn-primary" href="ajouter_pharmacie.php?id_pharmacien=<?= $ph['id_user'] ?>">Ajouter pharmacie</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
