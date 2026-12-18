<?php
// Les infos pour se connecter à PostgreSQL 
$hote   = 'localhost';
$port   = '5432';
$base   = 'pharmacie_garde';
$user   = 'postgres';
$mdp    = 'Franklinsaint73'; 

try {
    $pdo = new PDO("pgsql:host=$hote;port=$port;dbname=$base", $user, $mdp);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}
