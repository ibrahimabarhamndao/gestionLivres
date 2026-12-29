<!-- Icônes modifier et supprimer. Utilise la variable $id. -->
<form method="post" class="flex gap-2">
    <button name="modifier" value="<?= $id ?>" title="Modifier" aria-label="Modifier" class="rounded-lg bg-amber-100 p-2 text-amber-700 hover:bg-amber-200">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
    </button>
    <button name="demander_suppression" value="<?= $id ?>" title="Supprimer" aria-label="Supprimer" class="rounded-lg bg-red-100 p-2 text-red-700 hover:bg-red-200">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>
    </button>
</form>
