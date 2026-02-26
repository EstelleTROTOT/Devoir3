<?php ob_start(); ?>

<section class="mb-5">
    <h2>Bienvenue</h2>
    <p>Ceci est un template HTML5.</p>
</section>

<section>
    <h2>Produits disponibles</h2>
  <a href="<?= BASE_URL ?>/produit/ajouter" class="btn btn-success mb-3">Ajouter un produit</a>

    <div class="row">
        <?php foreach ($produits as $produit) : ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5><?= $produit['nom_produit'] ?></h5>
                        <p><?= $produit['description_produit'] ?></p>
                        <strong><?= $produit['prix_produit'] ?> €</strong><br><br>

                       <a href="<?= BASE_URL ?>/produit/details/<?= $produit['id_produit'] ?>" class="btn btn-info">Détails</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
$content = ob_get_clean();

?>
