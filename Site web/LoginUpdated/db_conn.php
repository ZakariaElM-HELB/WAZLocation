<?php
//Pour se connecter a la db en cas contraire connection failed
$host = "localhost";
$db_username = "root";
$pass_word = "";

$db_name = "test01";

$conn = mysqli_connect($host, $db_username, $pass_word, $db_name);

if (!$conn) {
	echo "Connection failed!";
}