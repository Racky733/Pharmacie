<?php
require 'config/connexion.php';
require 'includes/fonctions.php';
$pagePublique = true;
require 'includes/header.php';

$garde = gardeActuelle($pdo);

$q = trim($_GET['q'] ?? '');

$req = $pdo->prepare("SELECT p.*, u.prenom, u.nom AS nom_proprio
                      FROM pharmacie p
                      JOIN utilisateur u ON u.id_user = p.id_pharmacien
                      WHERE p.nom ILIKE ? OR p.adresse ILIKE ?
                      ORDER BY p.nom");
$req->execute(["%$q%", "%$q%"]);
$pharmacies = $req->fetchAll();

$med = trim($_GET['med'] ?? '');
$resultats = [];
if ($med !== '') {
    $req = $pdo->prepare("SELECT p.nom, p.adresse, p.telephone, p.fax, p.garde, m.nom AS medicament, m.prix
                          FROM medicament m
                          JOIN pharmacie p ON p.id_pharmacie = m.id_pharmacie
                          WHERE m.nom ILIKE ?
                            AND m.quantite > 0
                            AND (m.date_expiration IS NULL OR m.date_expiration >= CURRENT_DATE)
                          ORDER BY p.garde DESC, p.nom");
    $req->execute(["%$med%"]);
    $resultats = $req->fetchAll();
}

$lundi    = date('d/m', strtotime('monday this week'));
$dimanche = date('d/m', strtotime('sunday this week'));
?>

<section class="une">
  <div class="container une-dedans">
    <div class="une-texte">
    <?php if ($garde): ?>
      <p class="semaine">Semaine du <?= $lundi ?> au <?= $dimanche ?></p>
      <p class="statut">Pharmacie de garde</p>
      <h1><?= htmlspecialchars($garde['nom']) ?></h1>
      <p class="infos"><?= htmlspecialchars($garde['adresse']) ?><br>Tenue par <b><?= htmlspecialchars($garde['prenom'] . ' ' . $garde['nom_proprio']) ?></b></p>
      <a class="btn-appeler" href="tel:<?= htmlspecialchars($garde['fax'] ?: $garde['telephone']) ?>">Appeler le <?= htmlspecialchars($garde['fax'] ?: $garde['telephone']) ?></a>
    <?php else: ?>
      <p class="statut">Pas encore publiée</p>
      <h1>La garde de la semaine arrive bientôt.</h1>
      <p class="infos">En attendant, consultez la liste des pharmacies ci-dessous.</p>
    <?php endif; ?>
    </div>
    <span class="croix allume <?= $garde ? '' : 'eteinte' ?>"></span>
  </div>
</section>

<?php if ($garde): ?>
<div class="bandeau" aria-hidden="true">
  <div class="defile">
    <?php for ($i = 0; $i < 2; $i++):?>
    <span>Ouverte la nuit, le dimanche et les jours fériés ✚ <?= htmlspecialchars($garde['nom']) ?> ✚ <?= htmlspecialchars($garde['adresse']) ?> ✚ <?= htmlspecialchars($garde['fax'] ?: $garde['telephone']) ?> ✚ </span>
    <?php endfor; ?>
  </div>
</div>
<?php endif; ?>

<section class="container annuaire-zone" id="annuaire">
  <div class="annuaire-cote">
    <h2>Toutes les pharmacies de Diamniadio</h2>
    <p class="text-muted"><?= count($pharmacies) ?> pharmacie(s)<?= $q !== '' ? ' pour « ' . htmlspecialchars($q) . ' »' : '' ?></p>
    <form method="get" class="recherche">
      <input type="text" name="q" class="form-control" placeholder="Nom ou quartier" value="<?= htmlspecialchars($q) ?>">
      <button class="btn btn-success">Rechercher</button>
    </form>
    <a href="export_pharmacies.php" class="btn btn-outline-success btn-sm">Télécharger la liste (CSV)</a>

    <form method="get" action="#annuaire" class="recherche-med">
      <label for="med">Vous cherchez un médicament ?</label>
      <div class="d-flex gap-2">
        <input type="text" id="med" name="med" class="form-control form-control-sm" placeholder="Exemple : Paracétamol" value="<?= htmlspecialchars($med) ?>" required>
        <button class="btn btn-sm btn-outline-success">Chercher</button>
      </div>
    </form>
  </div>

  <?php if ($med !== ''): ?>
  <ul class="annuaire">
    <li class="titre-resultat">Pharmacies qui ont « <?= htmlspecialchars($med) ?> » en stock. <a href="index.php#annuaire">Voir toutes les pharmacies</a></li>
    <?php foreach ($resultats as $r): ?>
    <li class="<?= $r['garde'] ? 'de-garde' : '' ?>">
      <div class="nom"><?= htmlspecialchars($r['nom']) ?></div>
      <div class="adresse"><?= htmlspecialchars($r['medicament']) ?> disponible, <?= (int) $r['prix'] ?> F CFA. <?= htmlspecialchars($r['adresse']) ?></div>
      <a class="tel" href="tel:<?= htmlspecialchars($r['fax'] ?: $r['telephone']) ?>"><?= htmlspecialchars($r['fax'] ?: $r['telephone']) ?></a>
    </li>
    <?php endforeach; ?>
    <?php if (!$resultats): ?>
      <li class="vide">Aucune pharmacie n'a ce médicament en stock pour le moment.</li>
    <?php endif; ?>
  </ul>
  <?php else: ?>

  <ul class="annuaire">
    <?php foreach ($pharmacies as $p): ?>
    <li class="<?= $p['garde'] ? 'de-garde' : '' ?>">
      <div class="nom"><?= htmlspecialchars($p['nom']) ?></div>
      <div class="adresse"><?= htmlspecialchars($p['adresse']) ?>, tenue par <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom_proprio']) ?></div>
      <a class="tel" href="tel:<?= htmlspecialchars($p['fax'] ?: $p['telephone']) ?>"><?= htmlspecialchars($p['fax'] ?: $p['telephone']) ?></a>
    </li>
    <?php endforeach; ?>
    <?php if (!$pharmacies): ?>
      <li class="vide">Aucune pharmacie ne correspond à « <?= htmlspecialchars($q) ?> ». Essayez un autre nom ou quartier.</li>
    <?php endif; ?>
  </ul>
  <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
