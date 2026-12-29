<?php
$menu = ['accueil.php' => 'Tableau de bord', 'listeLivre.php' => 'Livres', 'listeLecteur.php' => 'Lecteurs',
         'listeCategorie.php' => 'Catégories', 'listeEmprunt.php' => 'Emprunts'];
$page = $page ?? 'accueil.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $menu[$page] ?? 'Bibliothèque' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Le toast disparaît seul après 4 secondes. */
        .toast { animation: cacher 0.5s ease 4s forwards; }
        @keyframes cacher { to { opacity: 0; visibility: hidden; } }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 md:flex">
<aside class="bg-slate-900 p-4 text-white md:min-h-screen md:w-64">
    <p class="mb-6 px-3 text-xl font-bold">Bibliothèque</p>
    <nav class="flex flex-wrap gap-1 md:flex-col">
        <?php foreach ($menu as $lien => $nom): ?>
            <a href="<?= $lien ?>" class="rounded-lg px-4 py-3 <?= $page === $lien ? 'bg-emerald-600 font-semibold' : 'text-slate-300 hover:bg-slate-800' ?>"><?= $nom ?></a>
        <?php endforeach; ?>
        <a href="deconnexion.php" class="rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">Déconnexion</a>
    </nav>
</aside>
<main class="min-w-0 flex-1 p-6 md:p-10">
    <h1 class="mb-8 text-3xl font-bold"><?= $menu[$page] ?? 'Bibliothèque' ?></h1>