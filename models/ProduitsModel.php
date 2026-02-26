<?php

class ProduitsModel extends Database
{
    public function getAll(): array
    {
        $db = new Database();
        $pdo = $db->getPDOConnection();

        $sql = "SELECT * FROM produits";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $db = new Database();
        $pdo = $db->getPDOConnection();

        $sql = "SELECT * FROM produits WHERE id_produit = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id", $id, \PDO::PARAM_INT);
        $stmt->execute();

        $produit = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $produit ?: null;
    }
    public function DisplayProductDetails(int $id): ?array
   {
    $db = new Database();
    $pdo = $db->getPDOConnection();

    $sql = "SELECT * FROM produits WHERE id_produit = :id";
    $statement = $pdo->prepare($sql);
    $statement->bindParam(":id", $id, \PDO::PARAM_INT);
    $statement->execute();

    $product_details = $statement->fetch(\PDO::FETCH_ASSOC);

    return $product_details ?: null;
    }
    public function create(string $nom, string $description, $prix): bool
    {
    $db = new Database();
    $pdo = $db->getPDOConnection();

    $sql = "INSERT INTO produits (nom_produit, description_produit, prix_produit)
            VALUES (:nom, :description, :prix)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':prix', $prix);

    return $stmt->execute();
    }
    // méthode ajouter
    public function ajouter(string $nom, string $description, $prix): bool
{
    $db = new Database();
    $pdo = $db->getPDOConnection();

    $sql = "INSERT INTO produits (nom_produit, description_produit, prix_produit)
            VALUES (:nom, :description, :prix)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':prix', $prix);

    return $stmt->execute();
}
// méthode supprimer
public function supprimer(int $id): bool
{
    $db = new Database();
    $pdo = $db->getPDOConnection();

    $sql = "DELETE FROM produits WHERE id_produit = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

    return $stmt->execute();
}
// méthode éditer
public function modifier(string $nom, string $description, $prix, int $id): bool
{
    $db = new Database();
    $pdo = $db->getPDOConnection();

    $sql = "UPDATE produits 
            SET nom_produit = :nom,
                description_produit = :description,
                prix_produit = :prix
            WHERE id_produit = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':prix', $prix);
    $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

    return $stmt->execute();
}

}