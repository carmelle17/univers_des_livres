<?php

require 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM livres WHERE id=?");

$stmt->execute([$id]);

$livre = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Détails du livre</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>
    <header>

<div class="logo">
    <img src="images/logo.png" alt="Logo">
    <h1>Univers des Livres</h1>
</div>

<nav>
    <a href="index.php">🏠 Accueil</a>
    <a href="results.php">📚 Livres</a>
    <a href="wishlist.php">❤️ Ma liste de lecture</a>
    <a href="admin.php">⚙️ Administration</a>
</nav>

</header>

<main>

<h1><?= $livre['titre']; ?></h1>

<p><strong>Auteur :</strong> <?= $livre['auteur']; ?></p>

<p><strong>Description :</strong></p>

<p><?= $livre['description']; ?></p>

<p><strong>Maison d'édition :</strong> <?= $livre['maison_edition']; ?></p>

<p><strong>Nombre d'exemplaires :</strong> <?= $livre['nombre_exemplaire']; ?></p>

<a href="results.php">Retour</a>

<a href="ajouter_liste.php?id=<?= $livre['id']; ?>">
    ❤️ Ajouter à ma liste de lecture
</a>
</main>

<footer>
    <p>&copy; 2026 Univers des Livres - Tous droits réservés.</p>
</footer>
</body>

</html>