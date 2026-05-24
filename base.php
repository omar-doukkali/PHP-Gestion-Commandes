<?php

$host = "localhost";
$db   = "gestion_commandes";
$user = "root";
$pass = "432321470";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Erreur connexion BD : " . $e->getMessage());
}
?>
