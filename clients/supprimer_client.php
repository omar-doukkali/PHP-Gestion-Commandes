<?php
require_once "../auth.php";
require_once "../base.php";

$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
  try {
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id=?");
    $stmt->execute([$id]);
  } catch (PDOException $e) {
    // si client a des commandes, suppression peut échouer (FK)
    // on affiche un message simple
    echo "<p style='color:red'>Impossible de supprimer : " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='liste_clients.php'>Retour</a></p>";
    exit;
  }
}
header("Location: liste_clients.php");
exit;
?>
