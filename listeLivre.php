<?php
require_once 'datas.php';
exigerConnexion();
$page = 'listeLivre.php';
$idModif = (int) ($_POST['modifier'] ?? 0);
if (!isset($_SESSION['livres'][$idModif])) {
    $idModif = 0;
}
require_once 'traitementLivres.php';

$aSupprimer = (int) ($_POST['demander_suppression'] ?? 0);
$nomSupprimer = '';
if (isset($_SESSION['livres'][$aSupprimer])) {
    $nomSupprimer = $_SESSION['livres'][$aSupprimer]['titre'];
} else {
    $aSupprimer = 0;
}

$valeurs = $_SESSION['livres'][$idModif] ?? [];
if (isset($_POST['enregistrer']) || isset($_POST['apercu'])) {
    $valeurs = $_POST;
}
$ouvrir = isset($_POST['ajouter']) || $idModif;

$q = '';
if (isset($_POST['q']) && is_string($_POST['q'])) {
    $q = trim($_POST['q']);
}
$livres = [];
foreach ($_SESSION['livres'] as $id => $livre) {
    if ($q === '' || stripos($livre['titre'] . ' ' . $livre['auteur'], $q) !== false) {
        $livres[$id] = $livre;
    }
}
$nbPages = max(1, ceil(count($livres) / 5));
$numero = max(1, min($nbPages, (int) ($_POST['p'] ?? 1)));
$livresPage = array_slice($livres, ($numero - 1) * 5, 5, true);
$categories = [];
foreach ($_SESSION['categories'] as $id => $categorie) {
    $categories[$id] = $categorie['nom'];
}
require 'entete.php';
?>
<div class="mb-6 flex flex-wrap justify-between gap-2">
    <form method="post" class="flex gap-2">
        <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Titre ou auteur" aria-label="Rechercher" class="rounded-lg border border-slate-300 p-2.5">
        <button class="rounded-lg bg-slate-900 px-4 text-white">Rechercher</button>
    </form>
    <form method="post"><button name="ajouter" class="rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Ajouter un livre</button></form>
</div>
<div class="overflow-x-auto rounded-2xl bg-white shadow">
<table class="w-full text-left">
    <tr class="bg-slate-100 text-sm uppercase text-slate-500"><th class="p-4">Image</th><th class="p-4">Titre</th><th class="p-4">Auteur</th><th class="p-4">Catégorie</th><th class="p-4">Disponibilité</th><th class="p-4">Actions</th></tr>
<?php foreach ($livresPage as $id => $livre): ?>
    <tr class="border-t hover:bg-slate-50">
        <td class="p-4"><img src="<?= htmlspecialchars($livre['image'] ?? '') ?>" alt="Couverture" class="h-36 w-28 rounded-lg border bg-slate-100 object-contain"></td>
        <td class="p-4"><?= htmlspecialchars($livre['titre']) ?></td>
        <td class="p-4"><?= htmlspecialchars($livre['auteur']) ?></td>
        <td class="p-4"><?= htmlspecialchars($categories[$livre['id_categorie']]) ?></td>
        <td class="p-4"><span class="rounded-full px-3 py-1 text-sm <?= estDisponible($id) ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' ?>"><?= estDisponible($id) ? 'Disponible' : 'Emprunté' ?></span></td>
        <td class="p-4"><?php require 'actions.php'; ?></td>
    </tr>
<?php endforeach; ?>
</table>
</div>
<div class="mt-4 flex justify-between">
    <p><?= count($livres) ?> livre(s)</p>
    <form method="post" class="flex gap-1">
        <input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>">
        <?php for ($i = 1; $i <= $nbPages; $i++): ?>
            <button name="p" value="<?= $i ?>" class="rounded-lg border px-3 py-1 <?= $i == $numero ? 'bg-emerald-600 text-white' : 'bg-white' ?>"><?= $i ?></button>
        <?php endfor; ?>
    </form>
</div>
<?php if ($ouvrir): ?>
<div class="fixed inset-0 z-30 bg-slate-900/50 flex justify-end">
    <div class="h-full w-full max-w-md overflow-y-auto bg-white p-6 shadow-2xl">
        <div class="mb-5 flex justify-between">
            <h2 class="text-xl font-bold"><?= $idModif ? 'Modifier' : 'Ajouter' ?> un livre</h2>
            <a href="listeLivre.php" aria-label="Fermer" class="text-2xl">&times;</a>
        </div>
        <form method="post" class="space-y-3" novalidate>
            <input type="hidden" name="<?= $idModif ? 'modifier' : 'ajouter' ?>" value="<?= $idModif ?: 1 ?>">
<div>
    <label for="image" class="font-medium">Image (URL) <span class="text-red-600">*</span></label>
    <input type="url" id="image" name="image" value="<?= htmlspecialchars($valeurs['image'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['image'] ?? '' ?></p>
</div>
<button name="apercu" class="w-full rounded-lg border border-slate-300 py-2">Voir l'aperçu de l'image</button>
<div class="flex h-72 items-center justify-center rounded-lg border bg-slate-50 p-2">
    <?php if (!empty($valeurs['image'])): ?>
        <img src="<?= htmlspecialchars($valeurs['image']) ?>" alt="Image introuvable" class="max-h-full max-w-full object-contain">
    <?php else: ?>
        <p class="text-slate-400">Aucun aperçu</p>
    <?php endif; ?>
</div>
<div>
    <label for="titre" class="font-medium">Titre <span class="text-red-600">*</span></label>
    <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($valeurs['titre'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['titre'] ?? '' ?></p>
</div>
<div>
    <label for="auteur" class="font-medium">Auteur <span class="text-red-600">*</span></label>
    <input type="text" id="auteur" name="auteur" value="<?= htmlspecialchars($valeurs['auteur'] ?? '') ?>" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <p class="text-sm text-red-600"><?= $errors['auteur'] ?? '' ?></p>
</div>
<div>
    <label for="id_categorie" class="font-medium">Catégorie <span class="text-red-600">*</span></label>
    <select id="id_categorie" name="id_categorie" class="mt-1 w-full rounded-lg border border-slate-300 p-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <option value="">Choisir</option>
        <?php foreach ($categories as $cle => $texte): ?>
            <option value="<?= $cle ?>" <?= $cle == ($valeurs['id_categorie'] ?? '') ? 'selected' : '' ?>><?= htmlspecialchars($texte) ?></option>
        <?php endforeach; ?>
    </select>
    <p class="text-sm text-red-600"><?= $errors['id_categorie'] ?? '' ?></p>
</div>

            <button name="enregistrer" class="w-full rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Enregistrer</button>
        </form>
    </div>
</div>
<?php endif; ?>
<?php require 'pied.php'; ?>
