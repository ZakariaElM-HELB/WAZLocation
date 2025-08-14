<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../LoginUpdated/header.php");
    exit();
}
if (empty($_SESSION['id']) && empty($_SESSION['username'])) {
    header("../LoginUpdated/header.php");
}
require ("../config/commandes.php");
$Produits = afficher();


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <?php include 'navbar admin/navbar.php'; ?>
    <div class="container py-5">
        <h2 class="text-center mb-4">Supprimer un Produit</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="post" class="mb-4">
                    <div class="mb-3">
                        <label for="idproduit" class="form-label">Identifiant du Produit</label>
                        <input type="number" class="form-control" id="idproduit" name="idproduit"
                            placeholder="Entrez l'identifiant du produit..." required>
                    </div>
                    <button type="submit" class="btn btn-danger" name="valider">Supprimer le produit</button>
                </form>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            <?php foreach ($Produits as $produit): ?>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../<?= $produit->image ?>" class="card-img-top" alt="Product Image">
                        <div class="card-body">
                            <h5 class="card-title"><?= $produit->id ?></h5>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>

<?php

if (isset($_POST['valider'])) {
    if (isset($_POST['idproduit'])) {
        if (!empty($_POST['idproduit']) and is_numeric($_POST['idproduit'])) {
            $idproduit = htmlspecialchars(strip_tags($_POST['idproduit']));

            try {
                supprimer($idproduit);
            } catch (Exception $e) {
                $e->getMessage();
            }
        }
    }
}
?>