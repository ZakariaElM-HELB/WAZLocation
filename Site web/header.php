<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="WAZ Location - Location de véhicules de luxe">
  <meta name="author" content="WAZ Location">
  <title>WAZ Location - Location de véhicules de luxe</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="indexsite.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <style>

  </style>
</head>

<body>
  <header>

    <div class="menu_toggle">
      <span></span>
    </div>
    <div class="logo">
      <p><span>WAZ</span>Location</p>
    </div>
    <ul class="menu">
      <li><a href="#home">Accueil</a></li>
      <li><a href="#cars">Véhicules</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="CKEditor/ckindex.php">Contact</a></li>
      <?php if (isset($_SESSION['id']) && $_SESSION['id'] == 1) { ?></li>
        <li><a href="admin/afficher.php">CRUD</a></li>
      <?php } ?>

    </ul>
    <nav>
      <div class="dropdown text-end">
        <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown"
          aria-expanded="false">
          <img src="https://i.pinimg.com/736x/97/21/05/972105c5a775f38cf33d3924aea053f1.jpg" alt="mdo" width="37"
            height="37" class="rounded-circle">
        </a>
        <ul class="dropdown-menu text-mid">

          <li><a class="dropdown-item" href="#">Settings</a></li>
          <li><a class="dropdown-item" href="#">Profile</a></li>

          <?php if (isset($_SESSION['id']) && $_SESSION['id'] > 0) { ?>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="login_btn"><a href="LoginUpdated/logout.php">se déconnecter</a></li>
          <?php } else { ?>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="login_btn"><a href="LoginUpdated/login.php">Login</a></li>
          <?php } ?></li>
        </ul>
      </div>
      <ul class="button_l">

      </ul>
    </nav>
  </header>