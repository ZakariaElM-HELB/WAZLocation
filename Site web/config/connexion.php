<?php

try {
    $access = new pdo("mysql:host=localhost;dbname=test01;charset=utf8", "root", "");
    $access->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
} catch (PDOException $e) {
    $e->getMessage();

}

?>