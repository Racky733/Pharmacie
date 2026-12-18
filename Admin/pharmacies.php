<?php
require '../config/connexion.php';
require '../includes/auth.php';
exigerRole('admin');

$pharmacies = $pdo->query("SELECT p.id_pharmacie, p.nom, p.adresse, p.telephone, p.garde,
                                  u.prenom || ' ' || u.nom AS proprietaire,
                                  COUNT(m.id_medicament) AS nb_medicaments
                           FROM pharmacie p
                           JOIN utilisateur u ON u.id_user = p.id_pharmacien
                           LEFT JOIN medicament m ON m.id_pharmacie = p.id_pharmacie
                           GROUP BY p.id_pharmacie, u.prenom, u.nom
                           ORDER BY p.nom")->fetchAll();

require '../includes/header.php';
?>
<h3>Pharmacies de la commune</h3>
<div class="table-responsive">
<table class="table">
  <tr><th>Pharmacie</th><th>Adresse</th><th>Téléphone</th><th>Pharmacien</th><th>Médicaments</th><th></th></tr>
  <?php foreach ($pharmacies as $p): ?>
  <tr>
    <td><b><?= htmlspecialchars($p['nom']) ?></b><?= $p['garde'] ? ' <span class="badge bg-success">de garde</span>' : '' ?></td>
    <td><?= htmlspecialchars($p['adresse']) ?></td>
    <td><?= htmlspecialchars($p['telephone']) ?></td>
    <td><?= htmlspecialchars($p['proprietaire']) ?></td>
    <td><?= $p['nb_medicaments'] ?></td>
    <td><a href="pharmacie.php?id=<?= $p['id_pharmacie'] ?>" class="btn btn-sm btn-success">Voir</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
