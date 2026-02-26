<?php


require_once __DIR__ . "/../models/ProduitsModel.php";

class ProduitController
{
     private \PDO $conn;

    public function __construct(\PDO $conn)
    {
        $this->conn = $conn;
    }

    public function index(): array
    {
        $model = new ProduitsModel();
        $produits = $model->getAll();

        $title = "Mon site";
        require __DIR__ . "/../views/produits/index.php";

        return [
            'title' => $title,
            'content' => $content
        ];
    }

    public function details($id): array
    {
        if (!$id) {
            echo "Aucun produit reçu";
            exit;
        }

        $model = new ProduitsModel();
        $produit = $model->getById((int)$id);

        if (!$produit) {
            echo "Produit non trouvé";
            exit;
        }

        $title = "Mon site";
        require __DIR__ . "/../views/produits/details.php";

        return [
            'title' => $title,
            'content' => $content
        ];
    }
    public function afficherDetailsProduit($id): array
    {
    if (!$id) {
        echo "Aucun produit reçu";
        exit;
    }

    $model = new ProduitsModel();
    $produit = $model->DisplayProductDetails((int)$id);

    if (!$produit) {
        echo "Produit non trouvé";
        exit;
    }

    $title = "Mon site";
    require __DIR__ . "/../views/produits/details.php";

    return [
        'title' => $title,
        'content' => $content
    ];
 }
public function ajouter(): array
{
    $model = new ProduitsModel();
    $title = "Ajouter un produit";

   
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim($_POST['nom_produit'] ?? '');
        $description = trim($_POST['description_produit'] ?? '');
        $prix = trim($_POST['prix_produit'] ?? '');

        $model->ajouter($nom, $description, $prix);

        header("Location: " . BASE_URL . "/");
        exit;
    }


    require __DIR__ . "/../views/produits/ajouter.php";

    return [
        'title' => $title,
        'content' => $content
    ];
}
public function supprimer($id)
{
    if (!$id) {
        header("Location: " . BASE_URL . "/");
        exit;
    }

    $model = new ProduitsModel();
    $model->supprimer((int)$id);

    header("Location: " . BASE_URL . "/");
    exit;
}
public function editer($id): array
{
    if (!$id) {
        header("Location: " . BASE_URL . "/");
        exit;
    }

    $model = new ProduitsModel();
    $produit = $model->getById((int)$id);
    $title = "Modifier le produit";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim($_POST['nom_produit'] ?? '');
        $description = trim($_POST['description_produit'] ?? '');
        $prix = trim($_POST['prix_produit'] ?? '');

        $model->modifier($nom, $description, $prix, (int)$id);

        header("Location: " . BASE_URL . "/produit/details/" . $id);
        exit;
    }

    require __DIR__ . "/../views/produits/editer_produit.php";

    return [
        'title' => $title,
        'content' => $content
    ];
}
}
