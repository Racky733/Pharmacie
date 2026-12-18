<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('agent');

$pharmacie = maPharmacie($pdo);
$id_vente = (int) ($_GET['id'] ?? 0);

$req = $pdo->prepare("SELECT v.id_vente, v.date_vente, u.prenom || ' ' || u.nom AS agent
                      FROM vente v JOIN utilisateur u ON u.id_user = v.id_agent
                      WHERE v.id_vente = ? AND v.id_agent = ?");
$req->execute([$id_vente, $_SESSION['id_user']]);
$vente = $req->fetch();
if (!$vente) {
    die('Vente introuvable.');
}

$req = $pdo->prepare("SELECT m.nom, l.quantite, l.prix_unitaire, l.quantite * l.prix_unitaire AS montant
                      FROM ligne_vente l JOIN medicament m ON m.id_medicament = l.id_medicament
                      WHERE l.id_vente = ?
                      ORDER BY m.nom");
$req->execute([$id_vente]);
$lignes = $req->fetchAll();
$total = array_sum(array_column($lignes, 'montant'));

require '../includes/header.php';
?>
<div class="ticket">
  <h4><?= htmlspecialchars($pharmacie['nom']) ?></h4>
  <p><?= htmlspecialchars($pharmacie['adresse']) ?><br>Tél : <?= htmlspecialchars($pharmacie['fax'] ?: $pharmacie['telephone']) ?></p>
  <p>Ticket n°<?= $vente['id_vente'] ?><br><?= date('d/m/Y à H:i', strtotime($vente['date_vente'])) ?><br>Servi par <?= htmlspecialchars($vente['agent']) ?></p>
  <table class="table table-sm">
    <tr><th>Médicament</th><th>Qté</th><th>Prix</th><th>Montant</th></tr>
    <?php foreach ($lignes as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['nom']) ?></td>
      <td><?= $l['quantite'] ?></td>
      <td><?= number_format($l['prix_unitaire'], 0, ',', ' ') ?></td>
      <td><?= number_format($l['montant'], 0, ',', ' ') ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p class="total">Total : <?= number_format($total, 0, ',', ' ') ?> F CFA</p>
  <p>Merci de votre visite.</p>
</div>
<div class="pas-imprime mt-3">
  <button onclick="window.print()" class="btn btn-success">Imprimer</button>
  <a href="vente.php" class="ms-3">← Nouvelle vente</a>
</div>
<?php require '../includes/footer.php'; ?>
