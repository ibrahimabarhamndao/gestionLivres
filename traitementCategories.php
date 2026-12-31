<?php
$errors = [];
if (isset($_POST['supprimer'])) {
    $id = (int) $_POST['supprimer'];
    foreach ($_SESSION['livres'] as $livre) {
        if ($livre['id_categorie'] == $id) {
            retour('listeCategorie.php', 'Suppression impossible : cette catégorie contient des livres.', 'erreur');
        }
    }
    unset($_SESSION['categories'][$id]);
    retour('listeCategorie.php', 'Catégorie supprimée.');
}
if (isset($_POST['enregistrer'])) {
    $nom = post('nom');
    if ($nom === '') $errors['nom'] = 'Le nom est obligatoire.';
    foreach ($_SESSION['categories'] as $id => $c) {
        if ($id !== $idModif && strcasecmp($c['nom'], $nom) === 0) $errors['nom'] = 'Cette catégorie existe déjà.';
    }
    if (!$errors) {
        $_SESSION['categories'][$idModif ?: prochainId($_SESSION['categories'])] = ['nom' => $nom];
        retour('listeCategorie.php', 'Catégorie enregistrée.');
    }
}
