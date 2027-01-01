<?php
// Récupère un champ du formulaire, sans espaces autour.
function post($nom){
    return is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
}

// Bloque les visiteurs non connectés.
function exigerConnexion(){
    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php');
        exit;
    }
}

function prochainId($tableau){
    return empty($tableau) ? 1 : max(array_keys($tableau)) + 1;
}

// Vrai si au moins un emprunt utilise cet identifiant.
function aEmprunt($champ, $id){
    foreach ($_SESSION['emprunts'] as $emprunt) {
        if ($emprunt[$champ] == $id) {
            return true;
        }
    }
    return false;
}

// Un livre est disponible s'il n'a aucun emprunt sans date de retour.
function estDisponible($idLivre){
    foreach ($_SESSION['emprunts'] as $emprunt) {
        if ($emprunt['id_livre'] == $idLivre && $emprunt['date_retour'] === '') {
            return false;
        }
    }
    return true;
}

// Enregistre le message du toast puis recharge la page.
function retour($page, $message, $type = 'succes'){
    $_SESSION['message'] = $message;
    $_SESSION['type'] = $type;
    header("Location: $page");
    exit;
}
