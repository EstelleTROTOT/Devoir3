<?php ob_start(); ?>

<form method="post">
    <div class="mb-3">
        <label for="nom_produit" class="form-label">Nom du produit</label>
        <input type="text" name="nom_produit" id="nom_produit" class="form-control"
               value="<?= htmlspecialchars($produit['nom_produit']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="description_produit" class="form-label">Description</label>
        <textarea name="description_produit" id="description_produit" class="form-control" required><?= htmlspecialchars($produit['description_produit']) ?></textarea>
    </div>

    <div class="mb-3">
        <label for="prix_produit" class="form-label">Prix (€)</label>
        <input type="number" step="0.01" name="prix_produit" id="prix_produit" class="form-control"
               value="<?= htmlspecialchars($produit['prix_produit']) ?>" required>
    </div>

    <button type="submit" class="btn btn-warning">Mettre à jour</button>
    <a href="<?= BASE_URL ?>/produit/details/<?= $produit['id_produit'] ?>" class="btn btn-secondary">Annuler</a>
</form>

<?php $content = ob_get_clean(); ?>