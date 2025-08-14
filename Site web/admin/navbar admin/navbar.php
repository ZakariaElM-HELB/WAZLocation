<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
    <a class="navbar-brand" href="../"><img src="../Photo/WAZLocation.jpg" alt="Logo" style="width: <?php echo $_GET['size'] ?? '300px'; ?>;"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link" aria-current="page" href="../admin/afficher.php">Produits</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" aria-current="page" href="../admin/">Nouveau</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="supprimer.php">Suppression</a>
            </li>

            <li class="nav-item">
            <a class="nav-link" href="editer.php" >Modification</a>
            </li>
            
        </ul>
        <div style="margin-right: 200px">
        <h5 style="color: #545659; opacity: 0.5;">Connecté en tant que: <?php echo $_SESSION['username']; ?></h5>
        </div>
        <a class="btn btn-danger d-flex" style="display: flex; justify-content: flex-end;" href="../LoginUpdated/logout.php">Se deconnecter</a>
        </div>
    </div>
    </nav>