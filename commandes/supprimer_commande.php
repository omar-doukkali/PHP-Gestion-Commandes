<?php
require_once "../auth.php";
require_once "../base.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { header("Location: liste_commandes.php"); exit; }

// récupérer commande pour restaurer stock
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE id=?");
$stmt->execute([$id]);
$co = $stmt->fetch(PDO::FETCH_ASSOC);

if ($co) {
  // restaurer stock
  $stmt = $pdo->prepare("UPDATE produits SET stock = stock + ? WHERE id=?");
  $stmt->execute([(int)$co["quantite"], (int)$co["produit_id"]]);

  // supprimer commande
  $stmt = $pdo->prepare("DELETE FROM commandes WHERE id=?");
  $stmt->execute([$id]);
}

header("Location: liste_commandes.php");
exit;
?>
