<?php
require_once 'datas.php';
exigerConnexion();
$page = 'listeLecteur.php';
$idModif = (int) ($_POST['modifier'] ?? 0);
if (!isset($_SESSION['lecteurs'][$idModif])) {
    $idModif = 0;
}
require_once 'traitementLecteurs.php';

$aSupprimer = (int) ($_POST['demander_suppression'] ?? 0);
$nomSupprimer = '';
if (isset($_SESSION['lecteurs'][$aSupprimer])) {
    $nomSupprimer = $_SESSION['lecteurs'][$aSupprimer]['nom'];
} else {
    $aSupprimer = 0;
}

$valeurs = $_SESSION['lecteurs'][$idModif] ?? [];
if (isset($_POST['enregistrer']) || isset($_POST['apercu'])) {
    $valeurs = $_POST;
}
$ouvrir = isset($_POST['ajouter']) || $idModif;

if (isset($_POST['vue'])) {
    $_SESSION['vue_lecteurs'] = $_POST['vue'] === 'carte' ? 'carte' : 'liste';
}
$vue = $_SESSION['vue_lecteurs'] ?? 'liste';

require 'entete.php';
?>
<div class="mb-6 flex flex-wrap justify-between gap-2">
    <form method="post"><button name="ajouter" class="rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Ajouter un lecteur</button></form>
    <form method="post" class="flex gap-1">
    <button name="vue" value="liste" class="rounded-lg border px-4 py-2 <?= $vue === 'liste' ? 'bg-slate-900 text-white' : 'bg-white' ?>">Liste</button>
    <button name="vue" value="carte" class="rounded-lg border px-4 py-2 <?= $vue === 'carte' ? 'bg-slate-900 text-white' : 'bg-white' ?>">Cartes</button>
</form>
</div>
<?php if ($vue === 'carte'): ?>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($_SESSION['lecteurs'] as $id => $lecteur): ?>
    <div class="rounded-2xl bg-white p-5">
        <h2 class="text-lg font-bold"><?= htmlspecialchars($lecteur['prenom'] . ' ' . $lecteur['nom']) ?></h2>
        <p class="mb-4 text-slate-500"><?= htmlspecialchars($lecteur['telephone']) ?></p>
        <?php require 'actions.php'; ?>
    </div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="overflow-x-auto rounded-2xl bg-white shadow">
<table class="w-full text-left">
    <tr class="bg-slate-100 text-sm uppercase text-slate-500"><th class="p-4">Nom</th><th class="p-4">Prénom</th><th class="p-4">Téléphone</th><th class="p-4">Actions</th></tr>
<?php foreach ($_SESSION['lecteurs'] as $id => $lecteur): ?>
    <tr class="border-t hover:bg-slate-50">
        <td class="p-4"><?= htmlspecialchars($lecteur['nom']) ?></td>
        <td class="p-4"><?= htmlspecialchars($lecteur['prenom']) ?></td>
        <td class="p-4"><?= htmlspecialchars($lecteur['telephone']) ?></td>
        <td class="p-4"><?php require 'actions.php'; ?></td>
    </tr>
<?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php if ($ouvrir): ?>
<div class="fixed inset-0 z-30 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="max-h-full w-full max-w-md overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex justify-between">
            <h2 class="text-xl font-bold"><?= $idModif ? 'Modifier' : 'Ajouter' ?> un lecteur</h2>
            <a href="listeLecteur.php" aria-label="Fermer" class="text-2xl">&times;</a>
        </div>
        <form method="post" class="space-y-3" novalidate>
            <input type="hidden" name="<?= $idModif ? 'modifier' : 'ajouter' ?>" value="<?= $idModif ?: 1 ?>">
<div>
    <label for="nom" class="font-medium">Nom <span class="text-red-600">*</span></label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($valeurs['nom'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['nom'] ?? '' ?></p>
</div>
<div>
    <label for="prenom" class="font-medium">Prénom <span class="text-red-600">*</span></label>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($valeurs['prenom'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['prenom'] ?? '' ?></p>
</div>
<div>
    <label for="telephone" class="font-medium">Téléphone <span class="text-red-600">*</span></label>
    <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($valeurs['telephone'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['telephone'] ?? '' ?></p>
</div>

            <button name="enregistrer" class="w-full rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Enregistrer</button>
        </form>
    </div>
</div>
<?php endif; ?>
<?php require 'pied.php'; ?>
