<?php 
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['username'])) {

 ?>
<!DOCTYPE html>
<html>
<head>
	<title>HOME</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <h1>Hello <?php echo $_SESSION['nname']; ?></h1>
     <?php if($_SESSION['id']==1){ 
     
     echo "<a href='../admin/index.php'>Ajouter un produit</a>";
     
     echo " <br>";
     echo "<a href='../admin/supprimer.php'>Supprimer un produit</a>";
     }
     ?>
     <br>
     <a href="../index.php">Aller sur le site</a>
     <br>
     <a href="logout.php">Logout</a>
     
</body>
</html>

<?php 
}else{
     header("Location: header.php");
     exit();
}
 ?>