<?php
require_once "../auth.php";
require_once "../base.php";

$q = trim($_GET["q"] ?? "");

if ($q !== "") {
  $stmt = $pdo->prepare("SELECT * FROM clients WHERE nom LIKE ? ORDER BY id DESC");
  $stmt->execute(["%$q%"]);
  $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $clients = $pdo->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

$title = "Liste clients";
require_once "../header.php";
?>

<h2>Clients</h2>

<form method="get">
  <input name="q" placeholder="Recherche par nom..." value="<?= htmlspecialchars($q) ?>">
  <button type="submit">Rechercher</button>
  <a href="liste_clients.php">Réinitialiser</a>
</form>

<p><a href="ajouter_client.php">+ Ajouter client</a></p>

<table>
  <tr>
    <th>Code</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Actions</th>
  </tr>
  <?php foreach ($clients as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c["code_client"]) ?></td>
    <td><?= htmlspecialchars($c["nom"]) ?></td>
    <td><?= htmlspecialchars($c["prenom"]) ?></td>
    <td><?= htmlspecialchars($c["email"]) ?></td>
    <td><?= htmlspecialchars($c["telephone"] ?? "") ?></td>
    <td class="actions">
      <a href="modifier_client.php?id=<?= (int)$c["id"] ?>">Modifier</a>
      <a href="supprimer_client.php?id=<?= (int)$c["id"] ?>" onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<?php require_once "../footer.php"; ?>
