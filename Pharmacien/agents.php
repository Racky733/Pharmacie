<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$message = '';
$mesPharmacies = mesPharmacies($pdo);
$active = maPharmacie($pdo);

if (isset($_POST['supprimer'])) {
    try {
        $req = $pdo->prepare("DELETE FROM utilisateur WHERE id_user = ? AND role = 'agent' AND id_createur = ?");
        $req->execute([(int) $_POST['supprimer'], $_SESSION['id_user']]);
        $message = '<div class="alert alert-success">Agent supprimé.</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger">Cet agent a déjà enregistré des ventes : on ne peut pas le supprimer, sinon on perdrait l\'historique.</div>';
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = verifierUtilisateur($_POST);
    if (!in_array((int) ($_POST['id_pharmacie'] ?? 0), array_column($mesPharmacies, 'id_pharmacie'))) {
        $erreurs[] = 'Choisissez une de vos pharmacies.';
    }
    if ($erreurs) {
        $message = afficherErreurs($erreurs);
    } else {
        $hash = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
        try {
            $req = $pdo->prepare("INSERT INTO utilisateur
                  (nom, prenom, adresse, telephone, email, login, mot_de_passe, role, id_createur, id_pharmacie)
                  VALUES (?, ?, ?, ?, ?, ?, ?, 'agent', ?, ?)");
            $req->execute([
                $_POST['nom'], $_POST['prenom'], $_POST['adresse'], $_POST['telephone'],
                $_POST['email'] ?: null,
                $_POST['login'], $hash, $_SESSION['id_user'], (int) $_POST['id_pharmacie']
            ]);
            $message = '<div class="alert alert-success">Agent créé.</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Erreur : ce login ou cet email existe déjà.</div>';
        }
    }
}

$req = $pdo->prepare("SELECT u.*, p.nom AS pharmacie FROM utilisateur u
                      LEFT JOIN pharmacie p ON p.id_pharmacie = u.id_pharmacie
                      WHERE u.role = 'agent' AND u.id_createur = ? ORDER BY u.nom");
$req->execute([$_SESSION['id_user']]);
$agents = $req->fetchAll();

require '../includes/header.php';
?>
<h3>Mes agents</h3>
<?= $message ?>
<form method="post" class="card card-body mb-4">
  <h5>Créer un compte agent</h5>
  <div class="row g-2">
    <div class="col-md-6"><input name="prenom" class="form-control" placeholder="Prénom" required></div>
    <div class="col-md-6"><input name="nom" class="form-control" placeholder="Nom" required></div>
    <div class="col-md-6"><input name="adresse" class="form-control" placeholder="Adresse"></div>
    <div class="col-md-6"><input name="telephone" pattern="(7[05678]|33)[0-9]{7}" title="9 chiffres, ex : 771234567" class="form-control" placeholder="Téléphone"></div>
    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email"></div>
    <div class="col-md-6"><input name="login" class="form-control" placeholder="Login" required></div>
    <div class="col-md-6"><input type="password" minlength="6" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required></div>
    <div class="col-md-6">
      <select name="id_pharmacie" class="form-select" required>
        <?php foreach ($mesPharmacies as $p): ?>
          <option value="<?= $p['id_pharmacie'] ?>" <?= $active && $p['id_pharmacie'] == $active['id_pharmacie'] ? 'selected' : '' ?>>Travaille à : <?= htmlspecialchars($p['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <button class="btn btn-success mt-3">Créer</button>
</form>

<div class="table-responsive">
<table class="table table-striped bg-white">
  <tr><th>Nom</th><th>Pharmacie</th><th>Téléphone</th><th>Login</th><th>Actions</th></tr>
  <?php foreach ($agents as $a): ?>
  <tr>
    <td><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></td>
    <td><?= htmlspecialchars($a['pharmacie'] ?? '') ?></td>
    <td><?= htmlspecialchars($a['telephone']) ?></td>
    <td><?= htmlspecialchars($a['login']) ?></td>
    <td class="text-nowrap">
      <a href="modifier_agent.php?id=<?= $a['id_user'] ?>" class="btn btn-sm btn-outline-success">Modifier</a>
      <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cet agent ?')">
        <input type="hidden" name="supprimer" value="<?= $a['id_user'] ?>">
        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
