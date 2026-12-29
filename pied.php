</main>

<?php
$page = $page ?? 'accueil.php';
if (!empty($aSupprimer)):
    $nomSupprimer = $nomSupprimer ?? '';
?>
    <!-- Modal de confirmation de suppression -->
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <h2 class="text-xl font-bold">Confirmer la suppression</h2>
            <p class="my-4">Supprimer « <?= htmlspecialchars($nomSupprimer) ?> » ?</p>
            <form method="post" action="<?= htmlspecialchars($page) ?>" class="flex justify-end gap-2">
                <a href="<?= htmlspecialchars($page) ?>" class="rounded-lg border px-4 py-2">Annuler</a>
                <button name="supprimer" value="<?= htmlspecialchars((string) $aSupprimer) ?>" class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white">Supprimer</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($_SESSION['message'])): ?>
    <!-- Toast -->
    <div role="status" class="toast fixed right-4 top-4 z-50 rounded-xl px-5 py-4 font-medium text-white shadow-lg <?= ($_SESSION['type'] ?? '') === 'erreur' ? 'bg-red-600' : 'bg-emerald-600' ?>">
        <?= htmlspecialchars($_SESSION['message']) ?>
    </div>
    <?php unset($_SESSION['message'], $_SESSION['type']); ?>
<?php endif; ?>
</body>
</html>