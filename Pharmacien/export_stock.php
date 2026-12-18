<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$pharmacie = maPharmacie($pdo);
$req = $pdo->prepare("SELECT m.nom, c.libelle, m.prix::int AS prix, to_char(m.date_expiration, 'DD/MM/YYYY') AS expiration, m.quantite
                      FROM medicament m JOIN categorie c ON c.id_categorie = m.id_categorie
                      WHERE m.id_pharmacie = ? ORDER BY c.libelle, m.nom");
$req->execute([$pharmacie['id_pharmacie'] ?? 0]);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="stock.csv"');

$f = fopen('php://output', 'w');
fwrite($f, "\xEF\xBB\xBF");
fputcsv($f, ['medicament', 'categorie', 'prix', 'expiration', 'quantite'], ';');
while ($ligne = $req->fetch()) {
    fputcsv($f, $ligne, ';');
}
fclose($f);
