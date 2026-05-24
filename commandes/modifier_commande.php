<?php
require_once "../auth.php";
require_once "../base.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { header("Location: liste_commandes.php"); exit; }

// commande actuelle
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE id=?");
$stmt->execute([$id]);
$co = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$co) { header("Location: liste_commandes.php"); exit; }

// dropdowns
$clients = $pdo->query("SELECT id, code_client, nom, prenom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$produits = $pdo->query("SELECT id, nom, prix, stock FROM produits ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $client_id_new  = (int)($_POST["client_id"] ?? 0);
  $produit_id_new = (int)($_POST["produit_id"] ?? 0);
  $quantite_new   = (int)($_POST["quantite"] ?? 0);

  if ($client_id_new <= 0 || $produit_id_new <= 0 || $quantite_new <= 0) {
    $error = "Formulaire invalide.";
  } else {
    try {
      // annuler impact stock ancien (on remet l'ancienne quantité à l'ancien produit)
      $stmt = $pdo->prepare("UPDATE produits SET stock = stock + ? WHERE id=?");
      $stmt->execute([(int)$co["quantite"], (int)$co["produit_id"]]);

      // vérifier nouveau produit + stock
      $stmt = $pdo->prepare("SELECT * FROM produits WHERE id=?");
      $stmt->execute([$produit_id_new]);
      $p = $stmt->fetch(PDO::FETCH_ASSOC);
      if (!$p) { throw new Exception("Produit introuvable."); }

      if ((int)$p["stock"] < $quantite_new) {
        // on restaure l'impact stock ancien (on re-diminue) avant de refuser
        $stmt = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id=?");
        $stmt->execute([(int)$co["quantite"], (int)$co["produit_id"]]);
        throw new Exception("Stock insuffisant. Stock actuel: " . (int)$p["stock"]);
      }

      $prix_unitaire_new = (float)$p["prix"];
      $total_new = $prix_unitaire_new * $quantite_new;

      // mettre à jour la commande
      $stmt = $pdo->prepare("UPDATE commandes SET client_id=?, produit_id=?, quantite=?, prix_unitaire=?, total=? WHERE id=?");
      $stmt->execute([$client_id_new, $produit_id_new, $quantite_new, $prix_unitaire_new, $total_new, $id]);

      // diminuer stock nouveau produit
      $stmt = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id=?");
      $stmt->execute([$quantite_new, $produit_id_new]);

      header("Location: liste_commandes.php");
      exit;

    } catch (Throwable $e) {
      $error = $e->getMessage();
    }
  }
}

$title = "Modifier commande";
require_once "../header.php";
?>

<h2>Modifier commande #<?= (int)$co["id"] ?></h2>
<?php if ($error): ?><p class="bad"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
  <label>Client</label>
  <select name="client_id" required>
    <?php foreach ($clients as $c): ?>
      <option value="<?= (int)$c["id"] ?>" <?= ((int)$co["client_id"] === (int)$c["id"]) ? "selected" : "" ?>>
        <?= htmlspecialchars($c["code_client"] . " - " . $c["nom"] . " " . $c["prenom"]) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Produit</label>
  <select name="produit_id" required>
    <?php foreach ($produits as $p): ?>
      <option value="<?= (int)$p["id"] ?>" <?= ((int)$co["produit_id"] === (int)$p["id"]) ? "selected" : "" ?>>
        <?= htmlspecialchars($p["nom"] . " | Prix: " . $p["prix"] . " | Stock: " . $p["stock"]) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Quantité</label>
  <input type="number" name="quantite" min="1" value="<?= (int)$co["quantite"] ?>" required>

  <button type="submit">Mettre à jour</button>
</form>

<p class="small">Remarque: lors de la modification, le stock est recalculé (on remet l'ancien stock puis on applique le nouveau).</p>
<p><a href="liste_commandes.php">Retour</a></p>

<?php require_once "../footer.php"; ?>
