<?php
require 'config/connexion.php';
require 'includes/auth.php';
require 'includes/fonctions.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $mdp   = $_POST['mot_de_passe'];

    $req = $pdo->prepare('SELECT * FROM utilisateur WHERE login = ?');
    $req->execute([$login]);
    $user = $req->fetch();

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['nom']     = $user['prenom'] . ' ' . $user['nom'];

        header('Location: ' . $user['role'] . '/index.php');
        exit;
    } else {
        $erreur = 'Login ou mot de passe incorrect.';
    }
}

$garde = gardeActuelle($pdo);
$pagePublique = true;
require 'includes/header.php';
?>
<section class="acces">
  <div class="acces-enseigne une">
    <span class="croix allume"></span>
    <div class="acces-texte">
      <p class="statut">Espace professionnel</p>
      <h1>Gérez la garde, le stock et les ventes.</h1>
      <p class="infos">Réservé à la mairie, aux pharmaciens et à leurs agents.</p>
      <?php if ($garde): ?>
        <p class="acces-garde">De garde cette semaine : <b><?= htmlspecialchars($garde['nom']) ?></b></p>
      <?php endif; ?>
    </div>
  </div>

  <div class="acces-form">
    <form method="post" class="connexion">
      <h2>Connexion</h2>
      <p class="text-muted mb-4">Entrez les identifiants reçus de votre administrateur ou pharmacien.</p>

      <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= $erreur ?></div>
      <?php endif; ?>

      <label for="login" class="form-label">Login</label>
      <input type="text" id="login" name="login" class="form-control mb-3" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required autofocus>

      <label for="mdp" class="form-label">Mot de passe</label>
      <input type="password" id="mdp" name="mot_de_passe" class="form-control mb-4" required>

      <button class="btn btn-success w-100 py-3">Se connecter</button>
      <a href="index.php" class="d-inline-block mt-4">← Retour au site public</a>
    </form>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
