<?php
require_once "../auth.php";
require_once "../base.php";

$q = trim($_GET["q"] ?? "");

if ($q !== "") {
  $stmt = $pdo->prepare("SELECT * FROM produits WHERE nom LIKE ? ORDER BY id DESC");
  $stmt->execute(["%$q%"]);
  $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $produits = $pdo->query("SELECT * FROM produits ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

$title = "Liste produits";
require_once "../header.php";
?>

<h2>Produits</h2>

<form method="get">
  <input name="q" placeholder="Recherche par nom..." value="<?= htmlspecialchars($q) ?>">
  <button type="submit">Rechercher</button>
  <a href="liste_produits.php">Réinitialiser</a>
</form>

<p><a href="ajouter_produit.php">+ Ajouter produit</a></p>

<table>
  <tr>
    <th>Nom</th><th>Description</th><th>Prix</th><th>Stock</th><th>Actions</th>
  </tr>
  <?php foreach ($produits as $p): ?>
  <tr>
    <td><?= htmlspecialchars($p["nom"]) ?></td>
    <td><?= htmlspecialchars($p["description"] ?? "") ?></td>
    <td><?= htmlspecialchars($p["prix"]) ?></td>
    <td><?= (int)$p["stock"] ?></td>
    <td class="actions">
      <a href="modifier_produit.php?id=<?= (int)$p["id"] ?>">Modifier</a>
      <a href="supprimer_produit.php?id=<?= (int)$p["id"] ?>" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<?php require_once "../footer.php"; ?>
