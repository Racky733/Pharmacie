<?php

function gardeActuelle($pdo) {
    $req = $pdo->query("SELECT p.*, u.prenom, u.nom AS nom_proprio
                        FROM pharmacie p
                        JOIN utilisateur u ON u.id_user = p.id_pharmacien
                        WHERE p.garde = true");
    return $req->fetch();
}

function mesPharmacies($pdo) {
    $req = $pdo->prepare("SELECT * FROM pharmacie WHERE id_pharmacien = ? ORDER BY nom");
    $req->execute([$_SESSION['id_user']]);
    return $req->fetchAll();
}

function maPharmacie($pdo) {
    if ($_SESSION['role'] === 'agent') {
        $req = $pdo->prepare("SELECT p.* FROM pharmacie p
                              JOIN utilisateur u ON u.id_pharmacie = p.id_pharmacie
                              WHERE u.id_user = ?");
        $req->execute([$_SESSION['id_user']]);
        return $req->fetch();
    }

    $pharmacies = mesPharmacies($pdo);
    foreach ($pharmacies as $p) {
        if ($p['id_pharmacie'] == ($_SESSION['id_pharmacie'] ?? 0)) {
            return $p;
        }
    }
    return $pharmacies[0] ?? false;
}

function nomValide($texte) {
    return preg_match("/^[\p{L} '-]{2,50}$/u", trim($texte));
}

function telephoneValide($tel) {
    return preg_match('/^(7[05678]|33)[0-9]{7}$/', str_replace(' ', '', $tel));
}

function verifierUtilisateur($d, $modification = false) {
    $erreurs = [];
    if (!nomValide($d['prenom'])) $erreurs[] = 'Prénom invalide (lettres uniquement, 2 caractères minimum).';
    if (!nomValide($d['nom']))    $erreurs[] = 'Nom invalide (lettres uniquement, 2 caractères minimum).';
    if ($d['telephone'] !== '' && !telephoneValide($d['telephone']))
        $erreurs[] = 'Téléphone invalide (9 chiffres, ex : 771234567).';
    if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL))
        $erreurs[] = 'Email invalide.';
    if (!preg_match('/^[a-zA-Z0-9_.]{3,30}$/', $d['login']))
        $erreurs[] = 'Login invalide (3 caractères minimum, sans espace ni accent).';
    $mdpVide = $d['mot_de_passe'] === '';
    if (!($modification && $mdpVide) && strlen($d['mot_de_passe']) < 6)
        $erreurs[] = 'Le mot de passe doit faire au moins 6 caractères.';
    return $erreurs;
}

function verifierPharmacie($d) {
    $erreurs = [];
    if (strlen(trim($d['nom'])) < 2)     $erreurs[] = 'Nom de la pharmacie obligatoire.';
    if (strlen(trim($d['adresse'])) < 2) $erreurs[] = 'Adresse obligatoire.';
    if ($d['telephone'] !== '' && !telephoneValide($d['telephone']))
        $erreurs[] = 'Téléphone invalide (9 chiffres, ex : 338123456).';
    if ($d['fax'] !== '' && !telephoneValide($d['fax']))
        $erreurs[] = 'Fax invalide (9 chiffres).';
    if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL))
        $erreurs[] = 'Email invalide.';
    return $erreurs;
}

function verifierMedicament($d, $modification = false) {
    $erreurs = [];
    $minimum = $modification ? 0 : 1;
    if (strlen(trim($d['nom'])) < 2) $erreurs[] = 'Nom du médicament obligatoire.';
    if (!is_numeric($d['prix']) || $d['prix'] <= 0)  $erreurs[] = 'Le prix doit être un nombre positif.';
    if (!ctype_digit($d['quantite']) || (int) $d['quantite'] < $minimum)
        $erreurs[] = 'La quantité doit être un nombre entier positif.';
    $fab = $d['date_fabrication'];
    $exp = $d['date_expiration'];
    if ($fab !== '' && $fab > date('Y-m-d'))  $erreurs[] = 'La date de fabrication ne peut pas être dans le futur.';
    if (!$modification && $exp !== '' && $exp <= date('Y-m-d')) $erreurs[] = 'Ce médicament est déjà périmé : date d\'expiration dépassée.';
    if ($fab !== '' && $exp !== '' && $exp <= $fab)
        $erreurs[] = 'La date d\'expiration doit être après la date de fabrication.';
    return $erreurs;
}

function afficherErreurs($erreurs) {
    $html = '';
    foreach ($erreurs as $e) $html .= htmlspecialchars($e) . '<br>';
    return '<div class="alert alert-danger">' . $html . '</div>';
}

function categoriesVisibles($pdo, $id_pharmacien) {
    $req = $pdo->prepare("SELECT * FROM categorie
                          WHERE id_pharmacien IS NULL OR id_pharmacien = ?
                          ORDER BY libelle");
    $req->execute([$id_pharmacien]);
    return $req->fetchAll();
}
