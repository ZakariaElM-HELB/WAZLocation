<?php
session_start();
include "../config/commandes.php";
include "db_conn.php";

if (isset($_POST['uname']) && isset($_POST['pass_word'])) {

	function validate($data)
	{
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}

	$uname = validate($_POST['uname']);
	$pass = validate($_POST['pass_word']);

	if (empty($uname)) {
		header("Location: header.php?error=User Name is required");
		exit();
	} else if (empty($pass)) {
		header("Location: header.php?error=Password is required");
		exit();
	} else {
		$sql = "SELECT * FROM users WHERE username='$uname' AND pass_word='$pass'";

		$result = mysqli_query($conn, $sql);

		if (mysqli_num_rows($result) === 1) {
			$row = mysqli_fetch_assoc($result);
			if ($row['username'] === $uname && $row['pass_word'] === $pass) {
				$_SESSION['username'] = $row['username'];
				$_SESSION['nname'] = $row['name'];
				$_SESSION['id'] = $row['id'];
				header("Location: ../index.php");
				exit();
			} else {
				header("Location: header.php?error=Incorect User name or password");
				exit();
			}
		} else {
			header("Location: header.php?error=Incorect User name or password");
			exit();
		}
	}

} else {
	header("Location: header.php");
	exit();
}