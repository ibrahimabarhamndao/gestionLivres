<?php
$errors = [];
if (isset($_POST['supprimer'])) {
    $id = (int) $_POST['supprimer'];
    if (aEmprunt('id_lecteur', $id)) retour('listeLecteur.php', 'Suppression impossible : ce lecteur figure dans les emprunts.', 'erreur');
    unset($_SESSION['lecteurs'][$id]);
    retour('listeLecteur.php', 'Lecteur supprimé.');
}
if (isset($_POST['enregistrer'])) {
    $lecteur = ['nom' => post('nom'), 'prenom' => post('prenom'), 'telephone' => post('telephone')];
    foreach ($lecteur as $champ => $valeur) {
        if ($valeur === '') $errors[$champ] = 'Ce champ est obligatoire.';
    }
    if (!$errors) {
        $_SESSION['lecteurs'][$idModif ?: prochainId($_SESSION['lecteurs'])] = $lecteur;
        retour('listeLecteur.php', 'Lecteur enregistré.');
    }
}
