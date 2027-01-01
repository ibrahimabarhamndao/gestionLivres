<?php
require_once 'datas.php';
exigerConnexion();
$page = 'listeEmprunt.php';
require_once 'traitementEmprunt.php';
$ouvrir = isset($_POST['ajouter']);
$valeurs = ['date_emprunt' => date('Y-m-d')];
if (isset($_POST['enregistrer'])) {
    $valeurs = $_POST;
}
$emprunts = [];
foreach ($_SESSION['emprunts'] as $id => $emprunt) {
    if (!isset($_POST['encours']) || $emprunt['date_retour'] === '') {
        $emprunts[$id] = $emprunt;
    }
}
$livres = [];
foreach ($_SESSION['livres'] as $id => $livre) {
    if (estDisponible($id)) {
        $livres[$id] = $livre['titre'];
    }
}
$lecteurs = [];
foreach ($_SESSION['lecteurs'] as $id => $lecteur) {
    $lecteurs[$id] = $lecteur['prenom'] . ' ' . $lecteur['nom'];
}
require 'entete.php';
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-2">
    <form method="post"><button name="ajouter" class="rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Nouvel emprunt</button></form>
    <form method="post" class="flex gap-4 underline"><button name="tous">Tous</button><button name="encours">En cours</button></form>
</div>
<div class="overflow-x-auto rounded-2xl bg-white shadow">
<table class="w-full text-left">
    <tr class="bg-slate-100 text-sm uppercase text-slate-500"><th class="p-4">Livre</th><th class="p-4">Lecteur</th><th class="p-4">Emprunté le</th><th class="p-4">Rendu le</th><th class="p-4">Action</th></tr>
<?php foreach ($emprunts as $id => $emprunt): ?>
    <tr class="border-t hover:bg-slate-50">
        <td class="p-4"><?= htmlspecialchars($_SESSION['livres'][$emprunt['id_livre']]['titre']) ?></td>
        <td class="p-4"><?= htmlspecialchars($lecteurs[$emprunt['id_lecteur']]) ?></td>
        <td class="p-4"><?= htmlspecialchars($emprunt['date_emprunt']) ?></td>
        <td class="p-4"><?= htmlspecialchars($emprunt['date_retour'] ?: 'En cours') ?></td>
        <td class="p-4"><?php if ($emprunt['date_retour'] === ''): ?>
            <form method="post"><button name="rendre" value="<?= $id ?>" class="rounded-lg border border-emerald-600 px-3 py-1 text-emerald-700">Enregistrer le retour</button></form>
        <?php else: ?>Rendu<?php endif; ?></td>
    </tr>
<?php endforeach; ?>
</table>
</div>
<?php if ($ouvrir): ?>
<div class="fixed inset-0 z-30 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="max-h-full w-full max-w-md overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex justify-between">
            <h2 class="text-xl font-bold">Nouvel emprunt</h2>
            <a href="listeEmprunt.php" aria-label="Fermer" class="text-2xl">&times;</a>
        </div>
        <form method="post" class="space-y-3" novalidate>
            <input type="hidden" name="ajouter" value="1">
<div>
    <label for="id_livre" class="font-medium">Livre disponible <span class="text-red-600">*</span></label>
    <select id="id_livre" name="id_livre" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <option value="">Choisir</option>
        <?php foreach ($livres as $cle => $texte): ?>
            <option value="<?= $cle ?>" <?= $cle == ($valeurs['id_livre'] ?? '') ? 'selected' : '' ?>><?= htmlspecialchars($texte) ?></option>
        <?php endforeach; ?>
    </select>
    <p class="text-sm text-red-600"><?= $errors['id_livre'] ?? '' ?></p>
</div>
<div>
    <label for="id_lecteur" class="font-medium">Lecteur <span class="text-red-600">*</span></label>
    <select id="id_lecteur" name="id_lecteur" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <option value="">Choisir</option>
        <?php foreach ($lecteurs as $cle => $texte): ?>
            <option value="<?= $cle ?>" <?= $cle == ($valeurs['id_lecteur'] ?? '') ? 'selected' : '' ?>><?= htmlspecialchars($texte) ?></option>
        <?php endforeach; ?>
    </select>
    <p class="text-sm text-red-600"><?= $errors['id_lecteur'] ?? '' ?></p>
</div>
<div>
    <label for="date_emprunt" class="font-medium">Date d'emprunt <span class="text-red-600">*</span></label>
    <input type="date" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars($valeurs['date_emprunt'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['date_emprunt'] ?? '' ?></p>
</div>

            <button name="enregistrer" class="w-full rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Enregistrer</button>
        </form>
    </div>
</div>
<?php endif; ?>
<?php require 'pied.php'; ?>
