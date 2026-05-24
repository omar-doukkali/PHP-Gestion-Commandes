<?php
require_once "../auth.php";
require_once "../base.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { header("Location: liste_clients.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id=?");
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) { header("Location: liste_clients.php"); exit; }

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $code = trim($_POST["code_client"] ?? "");
  $nom = trim($_POST["nom"] ?? "");
  $prenom = trim($_POST["prenom"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $tel = trim($_POST["telephone"] ?? "");

  if ($code === "" || $nom === "" || $prenom === "" || $email === "") {
    $error = "Champs obligatoires manquants.";
  } else {
    try {
      $stmt = $pdo->prepare("UPDATE clients SET code_client=?, nom=?, prenom=?, email=?, telephone=? WHERE id=?");
      $stmt->execute([$code, $nom, $prenom, $email, $tel !== "" ? $tel : null, $id]);
      header("Location: liste_clients.php");
      exit;
    } catch (PDOException $e) {
      $error = "Erreur : " . $e->getMessage();
    }
  }
}

$title = "Modifier client";
require_once "../header.php";
?>

<h2>Modifier client</h2>
<?php if ($error): ?><p class="bad"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
  <label>Code client *</label>
  <input name="code_client" value="<?= htmlspecialchars($client["code_client"]) ?>" required>

  <label>Nom *</label>
  <input name="nom" value="<?= htmlspecialchars($client["nom"]) ?>" required>

  <label>Prénom *</label>
  <input name="prenom" value="<?= htmlspecialchars($client["prenom"]) ?>" required>

  <label>Email *</label>
  <input type="email" name="email" value="<?= htmlspecialchars($client["email"]) ?>" required>

  <label>Téléphone</label>
  <input name="telephone" value="<?= htmlspecialchars($client["telephone"] ?? "") ?>">

  <button type="submit">Mettre à jour</button>
</form>

<p><a href="liste_clients.php">Retour</a></p>

<?php require_once "../footer.php"; ?>
