<?php
$errors = [];
if (isset($_POST['supprimer'])) {
    $id = (int) $_POST['supprimer'];
    if (aEmprunt('id_livre', $id)) retour('listeLivre.php', 'Suppression impossible : ce livre figure dans les emprunts.', 'erreur');
    unset($_SESSION['livres'][$id]);
    retour('listeLivre.php', 'Livre supprimé.');
}
if (isset($_POST['enregistrer'])) {
    $livre = ['image' => post('image'), 'titre' => post('titre'), 'auteur' => post('auteur'), 'id_categorie' => (int) post('id_categorie')];
    if (!filter_var($livre['image'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $livre['image'])) {
        $errors['image'] = "Collez l'adresse d'une image (http ou https).";
    }
    if ($livre['titre'] === '') $errors['titre'] = 'Le titre est obligatoire.';
    if ($livre['auteur'] === '') $errors['auteur'] = "L'auteur est obligatoire.";
    if (!isset($_SESSION['categories'][$livre['id_categorie']])) $errors['id_categorie'] = 'Choisissez une catégorie.';
    if (!$errors) {
        $_SESSION['livres'][$idModif ?: prochainId($_SESSION['livres'])] = $livre;
        retour('listeLivre.php', 'Livre enregistré.');
    }
}
