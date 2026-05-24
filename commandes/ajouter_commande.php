<?php
require_once "../auth.php";
require_once "../base.php";

$error = "";

// dropdowns
$clients = $pdo->query("SELECT id, code_client, nom, prenom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$produits = $pdo->query("SELECT id, nom, prix, stock FROM produits ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $client_id  = (int)($_POST["client_id"] ?? 0);
  $produit_id = (int)($_POST["produit_id"] ?? 0);
  $quantite   = (int)($_POST["quantite"] ?? 0);

  if ($client_id <= 0 || $produit_id <= 0 || $quantite <= 0) {
    $error = "Veuillez remplir correctement le formulaire.";
  } else {
    try {

      $stmt = $pdo->prepare("SELECT * FROM produits WHERE id=?");
      $stmt->execute([$produit_id]);
      $p = $stmt->fetch(PDO::FETCH_ASSOC);

      if (!$p) { throw new Exception("Produit introuvable."); }

      if ((int)$p["stock"] < $quantite) {
        throw new Exception("Stock insuffisant. Stock actuel: " . (int)$p["stock"]);
      }

      $prix_unitaire = (float)$p["prix"];
      $total = $prix_unitaire * $quantite;

      // insert commande
      $stmt = $pdo->prepare("INSERT INTO commandes(client_id, produit_id, quantite, prix_unitaire, total) VALUES(?,?,?,?,?)");
      $stmt->execute([$client_id, $produit_id, $quantite, $prix_unitaire, $total]);
      $commande_id = (int)$pdo->lastInsertId();

      // diminuer stock
      $stmt = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id=?");
      $stmt->execute([$quantite, $produit_id]);

      // infos client
      $stmt = $pdo->prepare("SELECT * FROM clients WHERE id=?");
      $stmt->execute([$client_id]);
      $c = $stmt->fetch(PDO::FETCH_ASSOC);

      // Générer fichier Facture (fopen / fwrite / fclose
      $factureDir = __DIR__ . "/../Facture";
      if (!is_dir($factureDir)) {
        mkdir($factureDir, 0777, true);
      }

      $date = date("Y-m-d_H-i-s");
      $filename = $factureDir . "/commande_" . $date . ".txt";

      $f = fopen($filename, "w");

      $content  = "Commande ID: $commande_id\n";
      $content .= "Date: " . date("Y-m-d H:i:s") . "\n\n";
      $content .= "Client:\n";
      $content .= "  Code: " . $c["code_client"] . "\n";
      $content .= "  Nom: " . $c["nom"] . " " . $c["prenom"] . "\n";
      $content .= "  Email: " . $c["email"] . "\n\n";
      $content .= "Produit:\n";
      $content .= "  Nom: " . $p["nom"] . "\n";
      $content .= "  Prix unitaire: " . $prix_unitaire . "\n";
      $content .= "  Quantité: " . $quantite . "\n";
      $content .= "  Total: " . $total . "\n";

      fwrite($f, $content);
      fclose($f);

      header("Location: liste_commandes.php");
      exit;

    } catch (Throwable $e) {
      $error = $e->getMessage();
    }
  }
}

$title = "Ajouter commande";
require_once "../header.php";
?>

<h2>Ajouter commande</h2>
<?php if ($error): ?><p class="bad"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
  <label>Client</label>
  <select name="client_id" required>
    <option value="">-- choisir --</option>
    <?php foreach ($clients as $c): ?>
      <option value="<?= (int)$c["id"] ?>">
        <?= htmlspecialchars($c["code_client"] . " - " . $c["nom"] . " " . $c["prenom"]) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Produit</label>
  <select name="produit_id" required>
    <option value="">-- choisir --</option>
    <?php foreach ($produits as $p): ?>
      <option value="<?= (int)$p["id"] ?>">
        <?= htmlspecialchars($p["nom"] . " | Prix: " . $p["prix"] . " | Stock: " . $p["stock"]) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Quantité</label>
  <input type="number" name="quantite" min="1" required>

  <button type="submit">Valider</button>
</form>

<p><a href="liste_commandes.php">Retour</a></p>

<?php require_once "../footer.php"; ?>
