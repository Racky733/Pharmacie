<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('agent');

$pharmacie = maPharmacie($pdo);
if (!$pharmacie) {
    die("Votre pharmacien n'a pas encore de pharmacie.");
}

$message = '';
$saisies = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['qte'] ?? [] as $id_med => $qte) {
        if (trim($qte) !== '') {
            $saisies[(int) $id_med] = $qte;
        }
    }

    $erreurs = [];
    $lignes  = [];

    if (!$saisies) {
        $erreurs[] = 'Indiquez la quantité d\'au moins un médicament.';
    }

    $pdo->beginTransaction();

    foreach ($saisies as $id_med => $qte) {
        $req = $pdo->prepare("SELECT nom, prix, quantite, date_expiration FROM medicament
                              WHERE id_medicament = ? AND id_pharmacie = ? FOR UPDATE");
        $req->execute([$id_med, $pharmacie['id_pharmacie']]);
        $med = $req->fetch();

        if (!$med) {
            $erreurs[] = 'Médicament introuvable.';
        } elseif (!ctype_digit($qte) || (int) $qte <= 0) {
            $erreurs[] = htmlspecialchars($med['nom']) . ' : la quantité doit être un nombre entier positif.';
        } elseif ($med['date_expiration'] !== null && $med['date_expiration'] < date('Y-m-d')) {
            $erreurs[] = htmlspecialchars($med['nom']) . ' est périmé.';
        } elseif ((int) $qte > $med['quantite']) {
            $erreurs[] = 'Stock insuffisant pour ' . htmlspecialchars($med['nom']) . ' : il en reste seulement ' . $med['quantite'] . '.';
        } else {
            $lignes[] = ['id' => $id_med, 'nom' => $med['nom'], 'qte' => (int) $qte, 'prix' => $med['prix'], 'montant' => $med['prix'] * $qte];
        }
    }

    if ($erreurs) {
        $pdo->rollBack();
        $message = '<div class="alert alert-danger">Vente refusée, rien n\'a été enregistré :<br>' . implode('<br>', $erreurs) . '</div>';
    } else {
        $req = $pdo->prepare("INSERT INTO vente (id_agent) VALUES (?) RETURNING id_vente");
        $req->execute([$_SESSION['id_user']]);
        $id_vente = $req->fetch()['id_vente'];

        foreach ($lignes as $l) {
            $req = $pdo->prepare("UPDATE medicament SET quantite = quantite - ? WHERE id_medicament = ?");
            $req->execute([$l['qte'], $l['id']]);
            $req = $pdo->prepare("INSERT INTO ligne_vente (id_vente, id_medicament, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
            $req->execute([$id_vente, $l['id'], $l['qte'], $l['prix']]);
        }
        $pdo->commit();
        $total = array_sum(array_column($lignes, 'montant'));
        $message = '<div class="alert alert-success">Vente n°' . $id_vente . ' enregistrée : ' . count($lignes)
                 . ' médicament(s), total ' . number_format($total, 0, ',', ' ') . ' F CFA. '
                 . '<a href="ticket.php?id=' . $id_vente . '" class="btn btn-sm btn-success ms-2">Imprimer le ticket</a></div>';
        $saisies = [];
    }
}

$req = $pdo->prepare("SELECT m.id_medicament, m.nom, m.prix, m.quantite, c.libelle
                      FROM medicament m JOIN categorie c ON c.id_categorie = m.id_categorie
                      WHERE m.id_pharmacie = ? AND m.quantite > 0
                        AND (m.date_expiration IS NULL OR m.date_expiration >= CURRENT_DATE)
                      ORDER BY m.nom");
$req->execute([$pharmacie['id_pharmacie']]);
$medicaments = $req->fetchAll();

$req = $pdo->prepare("SELECT v.id_vente, v.date_vente,
                             STRING_AGG(m.nom || ' x' || l.quantite, ', ' ORDER BY m.nom) AS detail,
                             SUM(l.quantite * l.prix_unitaire) AS total
                      FROM vente v
                      JOIN ligne_vente l ON l.id_vente = v.id_vente
                      JOIN medicament m  ON m.id_medicament = l.id_medicament
                      WHERE v.id_agent = ?
                      GROUP BY v.id_vente, v.date_vente
                      ORDER BY v.date_vente DESC LIMIT 10");
$req->execute([$_SESSION['id_user']]);
$ventes = $req->fetchAll();

require '../includes/header.php';
?>
<h3>Enregistrer une vente</h3>
<p class="text-muted">Saisissez la quantité de chaque médicament acheté, puis validez une seule fois.</p>
<?= $message ?>
<form method="post" class="card card-body mb-4">
  <div class="table-responsive">
  <table class="table align-middle">
    <tr><th>Médicament</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Quantité</th></tr>
    <?php foreach ($medicaments as $m): ?>
    <tr>
      <td><?= htmlspecialchars($m['nom']) ?></td>
      <td><?= htmlspecialchars($m['libelle']) ?></td>
      <td><?= (int) $m['prix'] ?> F</td>
      <td><?= $m['quantite'] ?></td>
      <td style="max-width:110px"><input type="number" min="1" name="qte[<?= $m['id_medicament'] ?>]" value="<?= htmlspecialchars($saisies[$m['id_medicament']] ?? '') ?>" class="form-control"></td>
    </tr>
    <?php endforeach; ?>
  </table>
  </div>
  <button class="btn btn-success">Valider la vente</button>
</form>

<h5>Mes dernières ventes</h5>
<div class="table-responsive">
<table class="table table-striped bg-white">
  <tr><th>N°</th><th>Date</th><th>Médicaments</th><th>Total</th><th></th></tr>
  <?php foreach ($ventes as $v): ?>
  <tr>
    <td><?= $v['id_vente'] ?></td>
    <td><?= date('d/m/Y H:i', strtotime($v['date_vente'])) ?></td>
    <td><?= htmlspecialchars($v['detail']) ?></td>
    <td><?= number_format($v['total'], 0, ',', ' ') ?> F</td>
    <td><a href="ticket.php?id=<?= $v['id_vente'] ?>">Ticket</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<a href="index.php">← Retour au stock</a>
<?php require '../includes/footer.php'; ?>
