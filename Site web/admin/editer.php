<?php
session_start();

require ("../config/commandes.php");
$Produits = afficher();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <style>
        body {
            padding-top: 20px;
        }

        .form-control {
            margin-bottom: 10px;
        }

        .btn {
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <?php include 'navbar admin/navbar.php'; ?>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2 class="text-center mb-4">Modifier Produit</h2>
                <?php foreach ($Produits as $produit): ?>
                    <form method="post">
                        <div class="mb-3">
                            <label for="image" class="form-label">Lien de l'image</label>
                            <input type="text" class="form-control" id="image" name="image" value="<?= $produit->image ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du Produit</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?= $produit->nom ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="prix" class="form-label">Prix</label>
                            <input type="number" class="form-control" id="prix" name="prix" value="<?= $produit->prix ?>"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary" name="valider">Enregistrer</button>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0"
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

            if (isset($_GET['id'])) {

                if (!empty($_GET['id']) or is_numeric($_GET['id'])) {
                    $id = $_GET['id'];
                }
            }

            try {
                modifier($image, $nom, $prix, $id);
            } catch (Exception $e) {
                $e->getMessage();
            }

        }
    }
}

?>