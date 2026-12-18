<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
$req = $pdo->prepare("SELECT v.id_vente, to_char(v.date_vente, 'DD/MM/YYYY HH24:MI') AS date_vente,
                             m.nom, l.quantite, l.prix_unitaire::int AS prix_unitaire,
                             (l.quantite * l.prix_unitaire)::int AS montant,
                             u.prenom || ' ' || u.nom AS agent
                      FROM vente v
                      JOIN ligne_vente l ON l.id_vente = v.id_vente
                      JOIN medicament m  ON m.id_medicament = l.id_medicament
                      JOIN utilisateur u ON u.id_user = v.id_agent
                      WHERE m.id_pharmacie = ?
                      ORDER BY v.date_vente DESC, m.nom");
$req->execute([$pharmacie['id_pharmacie'] ?? 0]);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="ventes.csv"');

$f = fopen('php://output', 'w');
fwrite($f, "\xEF\xBB\xBF");
fputcsv($f, ['num_vente', 'date', 'medicament', 'quantite', 'prix_unitaire', 'montant', 'agent'], ';');
while ($ligne = $req->fetch()) {
    fputcsv($f, $ligne, ';');
}
fclose($f);
