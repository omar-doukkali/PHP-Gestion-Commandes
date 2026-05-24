<?php
require_once "../auth.php";
require_once "../base.php";

$q = trim($_GET["q"] ?? "");

// Liste avec jointures pour afficher infos client/produit
if ($q !== "") {
  $stmt = $pdo->prepare("
    SELECT co.*, cl.code_client, cl.nom AS client_nom, cl.prenom AS client_prenom, p.nom AS produit_nom
    FROM commandes co
    JOIN clients cl ON co.client_id = cl.id
    JOIN produits p ON co.produit_id = p.id
    WHERE cl.nom LIKE ?
    ORDER BY co.id DESC
  ");
  $stmt->execute(["%$q%"]);
  $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $commandes = $pdo->query("
    SELECT co.*, cl.code_client, cl.nom AS client_nom, cl.prenom AS client_prenom, p.nom AS produit_nom
    FROM commandes co
    JOIN clients cl ON co.client_id = cl.id
    JOIN produits p ON co.produit_id = p.id
    ORDER BY co.id DESC
  ")->fetchAll(PDO::FETCH_ASSOC);
}

$title = "Liste commandes";
require_once "../header.php";
?>

<h2>Commandes</h2>

<form method="get">
  <input name="q" placeholder="Recherche par nom client..." value="<?= htmlspecialchars($q) ?>">
  <button type="submit">Rechercher</button>
  <a href="liste_commandes.php">Réinitialiser</a>
</form>

<p><a href="ajouter_commande.php">+ Ajouter commande</a></p>

<table>
  <tr>
    <th>ID</th><th>Date</th><th>Client</th><th>Produit</th><th>Qté</th><th>PU</th><th>Total</th><th>Actions</th>
  </tr>
  <?php foreach ($commandes as $co): ?>
  <tr>
    <td><?= (int)$co["id"] ?></td>
    <td><?= htmlspecialchars($co["created_at"]) ?></td>
    <td><?= htmlspecialchars($co["code_client"] . " - " . $co["client_nom"] . " " . $co["client_prenom"]) ?></td>
    <td><?= htmlspecialchars($co["produit_nom"]) ?></td>
    <td><?= (int)$co["quantite"] ?></td>
    <td><?= htmlspecialchars($co["prix_unitaire"]) ?></td>
    <td><?= htmlspecialchars($co["total"]) ?></td>
    <td class="actions">
      <a href="modifier_commande.php?id=<?= (int)$co["id"] ?>">Modifier</a>
      <a href="supprimer_commande.php?id=<?= (int)$co["id"] ?>" onclick="return confirm('Supprimer cette commande ?')">Supprimer</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<p class="small">Les factures .txt sont dans le dossier <b>Facture/</b>.</p>

<?php require_once "../footer.php"; ?>
