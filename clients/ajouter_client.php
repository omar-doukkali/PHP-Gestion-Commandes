<?php
require_once "../auth.php";
require_once "../base.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $code = trim($_POST["code_client"] ?? "");
  $nom = trim($_POST["nom"] ?? "");
  $prenom = trim($_POST["prenom"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $tel = trim($_POST["telephone"] ?? "");

  if ($code === "" || $nom === "" || $prenom === "" || $email === "") {
    $error = "Tous les champs obligatoires doivent être remplis.";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO clients(code_client, nom, prenom, email, telephone) VALUES(?,?,?,?,?)");
      $stmt->execute([$code, $nom, $prenom, $email, $tel !== "" ? $tel : null]);
      header("Location: liste_clients.php");
      exit;
    } catch (PDOException $e) {
      $error = "Erreur : " . $e->getMessage();
    }
  }
}

$title = "Ajouter client";
require_once "../header.php";
?>

<h2>Ajouter client</h2>

<?php if ($error): ?><p class="bad"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
  <label>Code client *</label>
  <input name="code_client" required>

  <label>Nom *</label>
  <input name="nom" required>

  <label>Prénom *</label>
  <input name="prenom" required>

  <label>Email *</label>
  <input type="email" name="email" required>

  <label>Téléphone</label>
  <input name="telephone">

  <button type="submit">Enregistrer</button>
</form>

<p><a href="liste_clients.php">Retour</a></p>

<?php require_once "../footer.php"; ?>
