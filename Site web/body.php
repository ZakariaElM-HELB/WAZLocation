<section id="home">
  <div class="left">
    <h1>Choisissez<span> Le Véhicule </span> De Vos Rêves</h1>
    <p>Bienvenue dans le site de location de la WAZ Location, tout type de véhicule de luxe seront mis a dispostion,
      choisissez, profitez et goutez!</p>
    <a href="#cars">ACCEDER AU CATALOGUE</a>
  </div>
  <div class="right">
    <img src="Photo/image1.png">
  </div>
</section>


<!-- Les locations des vehicule -->
<section id="cars">
  <h1 class="section_title">Nos vehicules Premuim</h1>
</section>
<div class="album py-5 bg-body-tertiary">
  <div class="container">

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
      <?php foreach ($Produits as $produit): ?>
        <div class="col">
          <div class="card shadow-sm">
            <title><? $produit->nom ?></title><img src="<?= $produit->image ?>" alt>
            <div class="card-body">
              <p class="card-text"><?= $produit->nom ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <button type="button" class="btn btn-sm btn-outline-secondary "><a href="CKEditor/ckindex.php">LOUEZ
                      MAINTENANT</a></button>
                </div>
                <small class="text-body-secondary"><?= $produit->prix ?>€/jour</small>
              </div>
            </div>
          </div>
        </div>

      <?php endforeach; ?>


      </ul>
    </div>
    <p> </p>
    <!-- véhicule mid gamme -->

    <?php include 'voituremid.php'; ?>