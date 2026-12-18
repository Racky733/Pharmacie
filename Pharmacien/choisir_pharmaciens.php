<?php
require '../config/connexion.php';
require '../includes/auth.php';
require '../includes/fonctions.php';
exigerRole('pharmacien');

$id = (int) ($_POST['id_pharmacie'] ?? 0);

if (in_array($id, array_column(mesPharmacies($pdo), 'id_pharmacie'))) {
    $_SESSION['id_pharmacie'] = $id;
}

header('Location: index.php');
exit;
