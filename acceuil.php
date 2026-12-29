<?php
require_once 'datas.php';
exigerConnexion();
$page = 'accueil.php';
$enCours = 0;
foreach ($_SESSION['emprunts'] as $emprunt) {
    if ($emprunt['date_retour'] === '') {
        $enCours++;
    }
}
$stats = ['Livres' => count($_SESSION['livres']), 'Lecteurs' => count($_SESSION['lecteurs']),
          'Catégories' => count($_SESSION['categories']), 'Emprunts en cours' => $enCours];
// Les 6 derniers livres ajoutés : on inverse le tableau puis on garde les 6 premiers.
$derniers = array_slice(array_reverse($_SESSION['livres'], true), 0, 6, true);
require 'entete.php';
?>
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($stats as $nom => $nombre): ?>
        <div class="rounded-2xl bg-white p-6">
            <p class="text-slate-500"><?= $nom ?></p>
            <p class="text-5xl font-bold"><?= $nombre ?></p>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="mb-4 mt-10 text-xl font-bold">Les 6 derniers livres</h2>
<ul class="space-y-3">
    <?php foreach ($derniers as $id => $livre): ?>
        <li class="flex items-center gap-4 rounded-2xl bg-white p-4">
            <img src="<?= htmlspecialchars($livre['image'] ?? '') ?>" alt="Couverture" class="h-20 w-16 rounded-lg bg-slate-100 object-contain">
            <div class="min-w-0 flex-1">
                <p class="font-bold"><?= htmlspecialchars($livre['titre']) ?></p>
                <p class="text-slate-500"><?= htmlspecialchars($livre['auteur']) ?></p>
            </div>
            <span class="text-sm <?= estDisponible($id) ? 'text-emerald-700' : 'text-red-700' ?>"><?= estDisponible($id) ? 'Disponible' : 'Emprunté' ?></span>
        </li>
    <?php endforeach; ?>
</ul>
<?php if (empty($derniers)): ?>
    <p>Aucun livre enregistré.</p>
<?php endif; ?>
<?php require 'pied.php'; ?>
