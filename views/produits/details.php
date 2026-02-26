<?php ob_start(); ?>

<div class="card">
    <div class="card-body">
        <h1><?= $produit['nom_produit'] ?></h1>
        <p><?= $produit['description_produit'] ?></p>
        <p><strong>Prix : <?= $produit['prix_produit'] ?> €</strong></p>
        <a href="<?= BASE_URL ?>/" class="btn btn-secondary">Retour à la liste</a>     
        <a href="<?= BASE_URL ?>/produit/supprimer/<?= $produit['id_produit'] ?>"
            class="btn btn-danger"
            onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
            Supprimer
        </a>
            <a href="<?= BASE_URL ?>/produit/editer/<?= $produit['id_produit'] ?>"
            class="btn btn-warning">
            Éditer
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
