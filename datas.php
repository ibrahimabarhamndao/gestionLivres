<?php
session_start();

// Données de départ (un tableau par relation du MLD). La clé est la clé primaire.
$initial = [
    'utilisateurs' => [1 => ['login' => 'admin', 'mot_de_passe' => password_hash('admin123', PASSWORD_DEFAULT)]],
    'categories'   => [1 => ['nom' => 'Roman'], 2 => ['nom' => 'Informatique']],
    'livres'       => [1 => ['image' => 'https://placehold.co/200x300?text=Livre', 'titre' => 'Une si longue lettre', 'auteur' => 'Mariama Bâ', 'id_categorie' => 1]],
    'lecteurs'     => [1 => ['nom' => 'Diop', 'prenom' => 'Awa', 'telephone' => '77 000 00 00']],
    'emprunts'     => [],
];
// Si la session vient d'une ancienne version du code, on repart de zéro.
if (($_SESSION['version'] ?? 0) !== 2) {
    session_unset();
    $_SESSION['version'] = 2;
}
foreach ($initial as $cle => $valeur) {
    if (!isset($_SESSION[$cle])) {
        $_SESSION[$cle] = $valeur;
    }
}
require_once 'fonctions.php';
