<?php
require_once 'datas.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erreur = '';

if (isset($_POST['connexion'])) {
    $login = trim($_POST['login'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $utilisateurs = $_SESSION['utilisateurs'] ?? [];

    foreach ($utilisateurs as $id => $u) {
        if ($u['login'] === $login && password_verify($motDePasse, $u['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = $id;
            header('Location: accueil.php');
            exit;
        }
    }

    $erreur = 'Login ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-900 p-4">
    <form method="post" class="w-full max-w-sm space-y-4 rounded-2xl bg-white p-8 shadow">
        <h1 class="text-2xl font-bold">Connexion</h1>
        <p class="text-sm text-red-600"><?= htmlspecialchars($erreur) ?></p>
        <input name="login" placeholder="Login" aria-label="Login" class="w-full rounded-lg border p-2">
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" aria-label="Mot de passe" class="w-full rounded-lg border p-2">
        <button name="connexion" class="w-full rounded-lg bg-emerald-600 p-3 font-semibold text-white">Se connecter</button>
    </form>
</body>
</html>