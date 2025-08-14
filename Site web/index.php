<?php

require ("config/commandes.php");

$Produits = afficher();
?>

<?php include 'header.php'; ?>

<!-- L'accueil avec l'image en jpg + petit texte (bug mise en place a régler!) -->

<body>
    <?php include 'body.php'; ?>
</body>

<?php include 'footer.php'; ?>