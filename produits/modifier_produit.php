<?php
require_once "../auth.php";
require_once "../base.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { header("Location: liste_produits.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id=?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) { header("Location: liste_produits.php"); exit; }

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
      $stmt = $pdo->prepare("UPDATE produits SET nom=?, description=?, prix=?, stock=? WHERE id=?");
      $stmt->execute([$nom, $description !== "" ? $description : null, $prix, $stock, $id]);
      header("Location: liste_produits.php");
      exit;
    } catch (PDOException $e) {
      $error = "Erreur : " . $e->getMessage();
    }
  }
}

$title = "Modifier produit";
require_once "../header.php";
?>

<h2>Modifier produit</h2>
<?php if ($error): ?><p class="bad"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
  <label>Nom *</label>
  <input name="nom" value="<?= htmlspecialchars($produit["nom"]) ?>" required>

  <label>Description</label>
  <textarea name="description" rows="3"><?= htmlspecialchars($produit["description"] ?? "") ?></textarea>

  <label>Prix *</label>
  <input type="number" step="0.01" name="prix" min="0" value="<?= htmlspecialchars($produit["prix"]) ?>" required>

  <label>Stock *</label>
  <input type="number" name="stock" min="0" value="<?= (int)$produit["stock"] ?>" required>

  <button type="submit">Mettre à jour</button>
</form>

<p><a href="liste_produits.php">Retour</a></p>

<?php require_once "../footer.php"; ?>
