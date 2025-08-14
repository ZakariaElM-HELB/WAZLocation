<?php

function modifier($image, $nom, $prix, $id)
{
    if (require ("connexion.php")) {
        $req = $access->prepare("UPDATE produit SET `image` = ?, nom = ?, prix = ? WHERE id=?");

        $req->execute(
            array(
                $image,
                $nom,
                $prix,
                $id,
            )
        );

        $req->closeCursor();
    }
}

function afficherUnProduit($id)
{
    if (require ("connexion.php")) {
        $req = $access->prepare("SELECT * FROM produit WHERE id=?");

        $req->execute(array($id));

        $data = $req->fetchAll(PDO::FETCH_OBJ);

        return $data;

        $req->closeCursor();
    }
}

function ajouter($image, $nom, $prix)
{
    if (require ("connexion.php")) {
        $req = $access->prepare("INSERT INTO produit(image, nom, prix) VALUES(:image, :nom, :prix)");
        $req->execute(
            array(
                'image' => $image,
                'nom' => $nom,
                'prix' => $prix,
            )
        );
        $req->closeCursor();
    }
}


function afficher()
{
    if (require ("connexion.php")) {
        $req = $access->prepare("SELECT * FROM produit ORDER BY id ASC");

        $req->execute();

        $data = $req->fetchAll(PDO::FETCH_OBJ);

        return $data;

        $req->closeCursor();
    }
}
function supprimer($id)
{
    if (require ("connexion.php")) {
        $req = $access->prepare("DELETE FROM produit WHERE id=?");
        $req->execute(array($id));
    }
}
?>