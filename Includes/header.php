<?php
require_once __DIR__ . '/auth.php';
$racine = '/PharmacieGarde/';

$espace = isset($_SESSION['role']) && empty($pagePublique);

$menus = [
    'admin'      => ['index.php' => 'Tableau de bord', 'pharmaciens.php' => 'Pharmaciens', 'pharmacies.php' => 'Pharmacies', 'categories.php' => 'Catégories communes', 'publier_pharmacie.php' => 'Publier la garde'],
    'pharmacien' => ['index.php' => 'Tableau de bord', 'agents.php' => 'Mes agents', 'categories.php' => 'Mes catégories', 'ajouter_medicaments.php' => 'Ajouter des médicaments', 'stock.php' => 'Stock', 'ventes.php' => 'Ventes'],
    'agent'      => ['index.php' => 'Stock et garde', 'vente.php' => 'Enregistrer une vente'],
];
$pageActuelle = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pharmacies de garde - Diamniadio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">
    <link href="<?= $racine ?>assets/style.css" rel="stylesheet">
</head>
<body>
<?php if ($espace): ?>
<div class="espace">
  <aside class="cote">
    <a class="marque" href="<?= $racine ?>index.php"><span class="croix"></span> Garde<br>Diamniadio</a>
    <p class="qui"><?= htmlspecialchars($_SESSION['nom']) ?><br><span><?= htmlspecialchars($_SESSION['role']) ?></span></p>
    <?php if ($_SESSION['role'] === 'pharmacien' && isset($pdo)):
        $listePharmacies = mesPharmacies($pdo);
        $active = maPharmacie($pdo);
        if (count($listePharmacies) > 1): ?>
    <form method="post" action="<?= $racine ?>pharmacien/choisir_pharmacie.php" class="choix-pharmacie">
      <label for="choix">Pharmacie gérée</label>
      <select id="choix" name="id_pharmacie" class="form-select form-select-sm" onchange="this.form.submit()">
        <?php foreach ($listePharmacies as $p): ?>
          <option value="<?= $p['id_pharmacie'] ?>" <?= $p['id_pharmacie'] == $active['id_pharmacie'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
    <?php endif; endif; ?>
    <nav class="menu-cote">
      <?php foreach ($menus[$_SESSION['role']] as $fichier => $texte): ?>
        <a href="<?= $racine . $_SESSION['role'] . '/' . $fichier ?>" class="<?= $pageActuelle === $fichier ? 'actif' : '' ?>"><?= $texte ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="bas-cote">
      <a href="<?= $racine ?>index.php">Voir le site public</a>
      <a href="<?= $racine ?>logout.php">Déconnexion</a>
    </div>
  </aside>
  <main class="contenu">
<?php else: ?>
<nav class="navbar navbar-expand-md barre">
  <div class="container">
    <a class="navbar-brand" href="<?= $racine ?>index.php"><span class="croix"></span> Garde Diamniadio</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
      <?php if (isset($_SESSION['role'])): ?>
        <li class="nav-item"><a class="nav-link" href="<?= $racine . $_SESSION['role'] ?>/index.php">Mon espace</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $racine ?>logout.php">Déconnexion</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="<?= $racine ?>login.php">Espace professionnel</a></li>
      <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="<?= empty($pagePublique) ? 'container' : '' ?>">
<?php endif; ?>
