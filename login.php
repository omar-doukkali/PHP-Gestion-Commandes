<?php
session_start();
// In your login script, change the require to:
require_once __DIR__ . '/base.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $login = trim($_POST["login"] ?? "");
  $password = trim($_POST["password"] ?? "");

  $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
  $stmt->execute([$login]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  // mot de passe en clair (comme dans l'énoncé)
  if ($user && $password === $user["password"]) {
    $_SESSION["user"] = ["id" => $user["id"], "login" => $user["login"]];
    header("Location: index.php");
    exit;
  } else {
    $error = "Login ou mot de passe incorrect.";
  }
}

$title = "Login";
require_once "header.php";
?>

<h2>Connexion</h2>
<?php if ($error): ?>
  <p class="bad"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
  <label>Login</label>
  <input name="login" required>

  <label>Mot de passe</label>
  <input type="password" name="password" required>

  <button type="submit">Se connecter</>
</>

<?php require_once "footer.php"; ?>
