<?php
require_once "../auth.php";
require_once "../base.php";

$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
  try {
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id=?");
    $stmt->execute([$id]);
  } catch (PDOException $e) {
    echo "<p style='color:red'>Impossible de supprimer : " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='liste_produits.php'>Retour</a></p>";
    exit;
  }
}
header("Location: liste_produits.php");
exit;
?>
