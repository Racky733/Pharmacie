<?php

$req = $pdo->prepare("SELECT c.id_categorie, c.libelle, COALESCE(SUM(m.quantite), 0) AS total
                      FROM categorie c
                      LEFT JOIN medicament m ON m.id_categorie = c.id_categorie AND m.id_pharmacie = ?
                      WHERE c.id_pharmacien IS NULL OR c.id_pharmacien = ?
                      GROUP BY c.id_categorie, c.libelle
                      ORDER BY c.libelle");
$req->execute([$pharmacie['id_pharmacie'], $pharmacie['id_pharmacien']]);
$categories = $req->fetchAll();

$id_cat = (int) ($_GET['id_categorie'] ?? 0);
$sql = "SELECT m.*, c.libelle FROM medicament m
        JOIN categorie c ON c.id_categorie = m.id_categorie
        WHERE m.id_pharmacie = ?";
$params = [$pharmacie['id_pharmacie']];
if ($id_cat > 0) {
    $sql .= " AND m.id_categorie = ?";
    $params[] = $id_cat;
}
$req = $pdo->prepare($sql . " ORDER BY m.nom");
$req->execute($params);
$medicaments = $req->fetchAll();
?>
<h5>Stock par catégorie</h5>
<div class="row g-2 mb-3">
  <?php foreach ($categories as $c): ?>
  <div class="col-6 col-md-3">
    <a href="?id_categorie=<?= $c['id_categorie'] ?>" class="card card-body text-center text-decoration-none <?= $id_cat == $c['id_categorie'] ? 'border-success' : '' ?>">
      <div class="fs-4 fw-bold"><?= $c['total'] ?></div>
      <div class="small text-muted"><?= htmlspecialchars($c['libelle']) ?></div>
    </a>
  </div>
  <?php endforeach; ?>
</div>
<a href="?" class="small">Voir toutes les catégories</a>

<div class="table-responsive mt-2">
<table class="table table-striped bg-white">
  <tr><th>Médicament</th><th>Catégorie</th><th>Prix</th><th>Expiration</th><th>Quantité</th></tr>
  <?php foreach ($medicaments as $m): ?>
  <tr class="<?= $m['quantite'] == 0 ? 'table-danger' : '' ?>">
    <td><?= htmlspecialchars($m['nom']) ?></td>
    <td><?= htmlspecialchars($m['libelle']) ?></td>
    <td><?= $m['prix'] ?> F</td>
    <td><?= $m['date_expiration'] ?></td>
    <td><b><?= $m['quantite'] ?></b></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
