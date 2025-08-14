<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("../LoginUpdated/header.php");
    exit();
}
if (empty($_SESSION['id']) && empty($_SESSION['username'])) {
    header("../LoginUpdated/header.php");
}
require ("../config/commandes.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter dans WAZLocation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>

    <?php include 'navbar admin/navbar.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center mb-4">Ajouter un Produit</h2>
                <form method="post">
                    <div class="mb-3">
                        <label for="image" class="form-label">Lien de l'image</label>
                        <input type="text" class="form-control" id="image" name="image"
                            placeholder="Entrez le lien de l'image" required>
                    </div>
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom du Produit</label>
                        <input type="text" class="form-control" id="nom" name="nom"
                            placeholder="Entrez le nom du produit" required>
                    </div>
                    <div class="mb-3">
                        <label for="prix" class="form-label">Prix</label>
                        <input type="number" class="form-control" id="prix" name="prix" placeholder="Entrez le prix"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary" name="valider">Ajouter produit</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>

<?php

if (isset($_POST['valider'])) {
    if (isset($_POST['image']) and isset($_POST['nom']) and isset($_POST['prix'])) {
        if (!empty($_POST['image']) and !empty($_POST['nom']) and !empty($_POST['prix'])) {
            $image = htmlspecialchars(strip_tags($_POST['image']));
            $nom = htmlspecialchars(strip_tags($_POST['nom']));
            $prix = htmlspecialchars(strip_tags($_POST['prix']));
            try {
                ajouter($image, $nom, $prix);
            } catch (Exception $e) {
                $e->getMessage();
            }
        }
    }
}
?>