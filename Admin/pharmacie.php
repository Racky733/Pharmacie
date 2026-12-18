<?php
require '../config/connexion.php';
require '../includes/auth.php';
exigerRole('admin');

$id = (int) ($_GET['id'] ?? 0);
$req = $pdo->prepare("SELECT p.*, u.prenom || ' ' || u.nom AS proprietaire
                      FROM pharmacie p JOIN utilisateur u ON u.id_user = p.id_pharmacien
                      WHERE p.id_pharmacie = ?");
$req->execute([$id]);
$pharmacie = $req->fetch();
if (!$pharmacie) {
    die('Pharmacie introuvable.');
}

$req = $pdo->prepare("SELECT c.libelle, c.id_pharmacien, COUNT(m.id_medicament) AS nb, COALESCE(SUM(m.quantite), 0) AS total
                      FROM categorie c
                      LEFT JOIN medicament m ON m.id_categorie = c.id_categorie AND m.id_pharmacie = ?
                      WHERE c.id_pharmacien IS NULL OR c.id_pharmacien = ?
                      GROUP BY c.id_categorie, c.libelle, c.id_pharmacien
                      ORDER BY c.libelle");
$req->execute([$id, $pharmacie['id_pharmacien']]);
$categories = $req->fetchAll();

$req = $pdo->prepare("SELECT m.nom, m.prix, m.quantite, m.date_expiration, c.libelle
                      FROM medicament m JOIN categorie c ON c.id_categorie = m.id_categorie
                      WHERE m.id_pharmacie = ?
                      ORDER BY c.libelle, m.nom");
$req->execute([$id]);
$medicaments = $req->fetchAll();

require '../includes/header.php';
?>
<a href="pharmacies.php">← Toutes les pharmacies</a>
<h3 class="mt-2"><?= htmlspecialchars($pharmacie['nom']) ?></h3>
<p><?= htmlspecialchars($pharmacie['adresse']) ?>, tenue par <?= htmlspecialchars($pharmacie['proprietaire']) ?></p>

<h5>Catégories</h5>
<div class="table-responsive">
<table class="table">
  <tr><th>Catégorie</th><th>Type</th><th>Médicaments</th><th>Quantité en stock</th></tr>
  <?php foreach ($categories as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['libelle']) ?></td>
    <td><?= $c['id_pharmacien'] === null ? 'Commune' : 'Propre à la pharmacie' ?></td>
    <td><?= $c['nb'] ?></td>
    <td><?= $c['total'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>

<h5 class="mt-4">Médicaments</h5>
<div class="table-responsive">
<table class="table table-striped bg-white">
  <tr><th>Médicament</th><th>Catégorie</th><th>Prix</th><th>Expiration</th><th>Quantité</th></tr>
  <?php foreach ($medicaments as $m): ?>
  <tr class="<?= $m['quantite'] == 0 ? 'table-danger' : '' ?>">
    <td><?= htmlspecialchars($m['nom']) ?></td>
    <td><?= htmlspecialchars($m['libelle']) ?></td>
    <td><?= (int) $m['prix'] ?> F</td>
    <td><?= $m['date_expiration'] ? date('d/m/Y', strtotime($m['date_expiration'])) : '' ?></td>
    <td><b><?= $m['quantite'] ?></b></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$medicaments): ?>
  <tr><td colspan="5" class="text-muted">Aucun médicament enregistré.</td></tr>
  <?php endif; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
