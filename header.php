<?php

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title ?? "Gestion des Commandes") ?></title>
  <link rel="stylesheet" href="/style.css">
    <script src="/theme.js"></script>
</head>
<body>
<div class="container">
  <nav>
    <a href="/index.php">Dashboard</a>
    <a href="/clients/liste_clients.php">Clients</a>
    <a href="/produits/liste_produits.php">Produits</a>
    <a href="/commandes/liste_commandes.php">Commandes</a>
    <?php if (isset($_SESSION["user"])): ?>
      <span class="small">| Connecté: <?= htmlspecialchars($_SESSION["user"]["login"]) ?></span>
      <a href="/logout.php">Logout</a>
    <?php endif; ?>
      <button class="theme-toggle" type="button" onclick="toggleTheme()">🌙 / ☀️</button>
  </nav>
  <hr>
