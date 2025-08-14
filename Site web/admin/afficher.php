<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../LogineUpdated/header.php");
}

if (empty($_SESSION['id'])) {
    header("Location: ../LogineUpdated/header.php");
}

require ("../config/commandes.php");

$Produit = afficher();

?>

<!DOCTYPE html>
<html>

<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0"
        crossorigin="anonymous"></script>
    <title>Tous les produits</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <?php include 'navbar admin/navbar.php'; ?>


    <div class="album py-5 bg-light">
        <div class="container">

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">image</th>
                            <th scope="col">nom</th>
                            <th scope="col">prix</th>
                            <th scope="col">Editer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Produit as $produit): ?>
                            <tr>
                                <th scope="row"><?= $produit->id ?></th>
                                <td>
                                    <img src="../<?= $produit->image ?>" style="width: 60%">
                                </td>
                                <td><?= $produit->nom ?></td>
                                <td style="font-weight: bold; color: green;"><?= $produit->prix ?>€</td>
                                <td><a href="editer.php?id=<?= $produit->id ?>"><i class="fa fa-pencil"
                                            style="font-size: 30px;"></i></a></td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>


</body>

</html>

<?php


?>