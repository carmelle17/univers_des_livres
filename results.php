<?php
require 'config.php';

$recherche = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {

    $recherche = $_GET['search'];

    $stmt = $pdo->prepare("SELECT * FROM livres
    WHERE titre LIKE ?
    OR auteur LIKE ?");

    $stmt->execute([
        "%$recherche%",
        "%$recherche%"
    ]);

} else {

    $stmt = $pdo->query("SELECT * FROM livres");

}

$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Livres - Univers des Livres</title>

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

<h2>Liste des livres</h2>

<form method="GET">

<input
type="text"
name="search"
placeholder="Rechercher un livre ou un auteur"
value="<?= htmlspecialchars($recherche); ?>">

<button type="submit">

Rechercher

</button>

</form>

<br>

<?php

$images = [

"Le petit prince"=>"petit_prince.jpg",

"L'Étranger"=>"etranger.jpg",

"Les Misérables"=>"les_miserables.jpg",

"Notre-Dame de Paris"=>"notre_dame_paris.jpg",

"Harry Potter à l'école des sorciers"=>"harry_potter.jpg"

];

?>

<div class="books">

<?php if(count($livres)>0): ?>

<?php foreach($livres as $livre): ?>

<?php

$titre = trim($livre['titre']);

$image = "logo.png";

if (array_key_exists($titre, $images)) {
    $image = $images[$titre];
}

?>

<div class="book-card">

<img src="images/<?= $image; ?>" alt="<?= htmlspecialchars($livre['titre']); ?>">

<h3><?= htmlspecialchars($livre['titre']); ?></h3>

<p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']); ?></p>

<p><?= htmlspecialchars($livre['description']); ?></p>

<p><strong>Maison d'édition :</strong> <?= htmlspecialchars($livre['maison_edition']); ?></p>

<p><strong>Exemplaires :</strong> <?= $livre['nombre_exemplaire']; ?></p>

<a href="details.php?id=<?= $livre['id']; ?>">

Voir les détails

</a>

</div>

<?php endforeach; ?>

<?php else: ?>

<p>Aucun livre trouvé.</p>

<?php endif; ?>

</div>

</main>

<footer>

<p>&copy; 2026 Univers des Livres - Tous droits réservés.</p>

</footer>

<script src="js/script.js"></script>

</body>

</html>