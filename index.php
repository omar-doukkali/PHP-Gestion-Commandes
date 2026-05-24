<?php
require_once "auth.php";
require_once "base.php";

$nbClients = $pdo->query("SELECT COUNT(*) AS c FROM clients")->fetch(PDO::FETCH_ASSOC)["c"];
$nbProduits = $pdo->query("SELECT COUNT(*) AS c FROM produits")->fetch(PDO::FETCH_ASSOC)["c"];
$nbCommandes = $pdo->query("SELECT COUNT(*) AS c FROM commandes")->fetch(PDO::FETCH_ASSOC)["c"];
$stockFaible = $pdo->query("SELECT COUNT(*) AS c FROM produits WHERE stock <= 5")->fetch(PDO::FETCH_ASSOC)["c"];

$title = "Dashboard";
require_once "header.php";
?>

<h1>Statistique</h1>
<div class="grid">
    <div class="stat">
        <div class="k">Clients</div>
        <div class="v"><?= (int)$nbClients ?></div>
    </div>
    <div class="stat">
        <div class="k">Produits</div>
        <div class="v"><?= (int)$nbProduits ?></div>
    </div>
    <div class="stat">
        <div class="k">Commandes</div>
        <div class="v"><?= (int)$nbCommandes ?></div>
    </div>
    <div class="stat">
        <div class="k">Stock faible (≤5)</div>
        <div class="v"><?= (int)$stockFaible ?></div>
    </div>
</div>

<p class="small">
Astuce : ajoute d'abord des clients et des produits, ensuite crée des commandes.
</p>

<?php require_once "footer.php"; ?>
