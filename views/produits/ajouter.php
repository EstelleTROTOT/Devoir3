<?php ob_start(); ?>

<?php if (!empty($error)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label for="nom_produit" class="form-label">Nom du produit</label>
        <input type="text" name="nom_produit" id="nom_produit" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="description_produit" class="form-label">Description</label>
        <textarea name="description_produit" id="description_produit" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label for="prix_produit" class="form-label">Prix (€)</label>
        <input type="number" step="0.01" name="prix_produit" id="prix_produit" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Ajouter</button>
    <a href="<?= BASE_URL ?>/" class="btn btn-secondary">Retour</a>
</form>

<?php
$content = ob_get_clean();
