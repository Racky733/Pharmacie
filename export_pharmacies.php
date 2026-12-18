<?php
require 'config/connexion.php';

$req = $pdo->query("SELECT p.id_pharmacie, p.nom, p.adresse, COALESCE(NULLIF(p.fax, ''), p.telephone) AS telephone,
                           u.prenom || ' ' || u.nom AS proprietaire
                    FROM pharmacie p JOIN utilisateur u ON u.id_user = p.id_pharmacien
                    ORDER BY p.id_pharmacie");

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="pharmacies.csv"');

$f = fopen('php://output', 'w');
fwrite($f, "\xEF\xBB\xBF");
fputcsv($f, ['id', 'nom', 'adresse', 'telephone', 'proprietaire'], ';');
while ($ligne = $req->fetch()) {
    fputcsv($f, $ligne, ';');
}
fclose($f);
