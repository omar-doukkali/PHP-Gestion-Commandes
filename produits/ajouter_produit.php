<?php
require_once "../auth.php";
require_once "../base.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nom = trim($_POST["nom"] ?? "");
  $description = trim($_POST["description"] ?? "");
  $prix = trim($_POST["prix"] ?? "");
  $stock = trim($_POST["stock"] ?? "");

  if ($nom === "" || $prix === "" || $stock === "") {
    $error = "Champs obligatoires manquants.";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO produits(nom, description, prix, stock) VALUES(?,?,?,?)");
      $stmt->execute([$nom, $description !== "" ? $description : null, $prix, $stock]);
      header("Location: liste_produits.php");
      exit;
    } catch (PDOException $e) {
      $error = "Erreur : " . $e->getMessage();
    }
  }
}

$title = "Ajouter produit";
require_once "../header.php";
?>

<h2>Ajouter produit</h2>
<?php if ($error): ?><p class="bad"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
  <label>Nom *</label>
  <input name="nom" required>

  <label>Description</label>
  <textarea name="description" rows="3"></textarea>

  <label>Prix *</label>
  <input type="number" step="0.01" name="prix" min="0" required>

  <label>Stock *</label>
  <input type="number" name="stock" min="0" required>

  <button type="submit">Enregistrer</button>
</form>

<p><a href="liste_produits.php">Retour</a></p>

<?php require_once "../footer.php"; ?>
