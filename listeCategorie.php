<?php
require_once 'datas.php';
exigerConnexion();
$page = 'listeCategorie.php';
$idModif = (int) ($_POST['modifier'] ?? 0);
if (!isset($_SESSION['categories'][$idModif])) {
    $idModif = 0;
}
require_once 'traitementCategories.php';

$aSupprimer = (int) ($_POST['demander_suppression'] ?? 0);
$nomSupprimer = '';
if (isset($_SESSION['categories'][$aSupprimer])) {
    $nomSupprimer = $_SESSION['categories'][$aSupprimer]['nom'];
} else {
    $aSupprimer = 0;
}

$valeurs = $_SESSION['categories'][$idModif] ?? [];
if (isset($_POST['enregistrer']) || isset($_POST['apercu'])) {
    $valeurs = $_POST;
}
$ouvrir = isset($_POST['ajouter']) || $idModif;

require 'entete.php';
?>
<form method="post" class="mb-6 rounded-2xl bg-white p-5 shadow" novalidate>
    <?php if ($idModif): ?><input type="hidden" name="modifier" value="<?= $idModif ?>"><?php endif; ?>
    <label for="nom" class="font-medium"><?= $idModif ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?> <span class="text-red-600">*</span></label>
    <div class="mt-2 flex flex-wrap gap-2">
        <input id="nom" name="nom" value="<?= htmlspecialchars($valeurs['nom'] ?? '') ?>" class="flex-1 rounded-lg border border-slate-300 p-2.5">
        <button name="enregistrer" class="rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700"><?= $idModif ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($idModif): ?><a href="listeCategorie.php" class="rounded-lg border px-4 py-2.5">Annuler</a><?php endif; ?>
    </div>
    <p class="text-sm text-red-600"><?= $errors['nom'] ?? '' ?></p>
</form>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($_SESSION['categories'] as $id => $categorie): ?>
    <div class="flex items-center justify-between rounded-2xl bg-white p-5">
        <h2 class="text-lg font-bold"><?= htmlspecialchars($categorie['nom']) ?></h2>
        <?php require 'actions.php'; ?>
    </div>
<?php endforeach; ?>
</div>
<?php require 'pied.php'; ?>
