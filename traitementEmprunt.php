<?php
$errors = [];
// Retour : on remplit la date de retour, le livre redevient disponible.
if (isset($_POST['rendre'])) {
    $id = (int) $_POST['rendre'];
    if (isset($_SESSION['emprunts'][$id]) && $_SESSION['emprunts'][$id]['date_retour'] === '') {
        $_SESSION['emprunts'][$id]['date_retour'] = date('Y-m-d');
    }
    retour('listeEmprunt.php', 'Retour enregistré.');
}
if (isset($_POST['enregistrer'])) {
    $idLivre = (int) post('id_livre');
    $idLecteur = (int) post('id_lecteur');
    $date = post('date_emprunt');
    if (!isset($_SESSION['livres'][$idLivre]) || !estDisponible($idLivre)) $errors['id_livre'] = 'Choisissez un livre disponible.';
    if (!isset($_SESSION['lecteurs'][$idLecteur])) $errors['id_lecteur'] = 'Choisissez un lecteur.';
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date || $date > date('Y-m-d')) $errors['date_emprunt'] = 'Date invalide ou future.';
    if (!$errors) {
        $_SESSION['emprunts'][prochainId($_SESSION['emprunts'])] =
            ['id_livre' => $idLivre, 'id_lecteur' => $idLecteur, 'date_emprunt' => $date, 'date_retour' => ''];
        retour('listeEmprunt.php', 'Emprunt enregistré.');
    }
}
