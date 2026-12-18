<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
if (!$pharmacie) {
    die("Vous n'avez pas encore de pharmacie.");
}

$req = $pdo->prepare("SELECT v.id_vente, v.date_vente,
                             STRING_AGG(m.nom || ' x' || l.quantite, ', ' ORDER BY m.nom) AS detail,
                             SUM(l.quantite * l.prix_unitaire) AS montant,
                             u.prenom || ' ' || u.nom AS agent
                      FROM vente v
                      JOIN ligne_vente l ON l.id_vente = v.id_vente
                      JOIN medicament m  ON m.id_medicament = l.id_medicament
                      JOIN utilisateur u ON u.id_user = v.id_agent
                      WHERE m.id_pharmacie = ?
                      GROUP BY v.id_vente, v.date_vente, u.prenom, u.nom
                      ORDER BY v.date_vente DESC");
$req->execute([$pharmacie['id_pharmacie']]);
$ventes = $req->fetchAll();

$total = array_sum(array_column($ventes, 'montant'));

require '../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h3 class="mb-0">Ventes de ma pharmacie</h3>
  <a href="export_ventes.php" class="btn btn-outline-success btn-sm">Exporter les ventes (CSV)</a>
</div>
<p>Total : <b><?= number_format($total, 0, ',', ' ') ?> F CFA</b></p>

<div class="table-responsive">
<table class="table">
  <tr><th>N°</th><th>Date</th><th>Médicaments</th><th>Montant</th><th>Agent</th></tr>
  <?php foreach ($ventes as $v): ?>
  <tr>
    <td><?= $v['id_vente'] ?></td>
    <td><?= date('d/m/Y H:i', strtotime($v['date_vente'])) ?></td>
    <td><?= htmlspecialchars($v['detail']) ?></td>
    <td><?= number_format($v['montant'], 0, ',', ' ') ?> F</td>
    <td><?= htmlspecialchars($v['agent']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
