<?php
require_once 'datas.php';
// On retire seulement la connexion : session_destroy() effacerait aussi les données.
unset($_SESSION['utilisateur']);
header('Location: index.php');
