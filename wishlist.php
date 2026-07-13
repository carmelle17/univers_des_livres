<?php
require 'config.php';

$stmt = $pdo->query("
SELECT livres.*
FROM liste_lecture
INNER JOIN livres
ON liste_lecture.id_livre = livres.id
");

$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ma liste de lecture</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<div class="logo">

<img src="images/logo.png" alt="Logo Univers des Livres">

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

<h2>Ma liste de lecture</h2>

<?php if(count($livres)>0): ?>

<?php foreach($livres as $livre): ?>

<div class="book-card">

<h3><?= htmlspecialchars($livre['titre']); ?></h3>

<p><strong>Auteur :</strong>
<?= htmlspecialchars($livre['auteur']); ?>
</p>

<p>
<?= htmlspecialchars($livre['description']); ?>
</p>

<p><strong>Maison d'édition :</strong>
<?= htmlspecialchars($livre['maison_edition']); ?>
</p>

<p><strong>Nombre d'exemplaires :</strong>
<?= htmlspecialchars($livre['nombre_exemplaire']); ?>
</p>

<a href="details.php?id=<?= $livre['id']; ?>">
Voir les détails
</a>
<a href="supprimer_liste.php?id=<?= $livre['id']; ?>"
   onclick="return confirm('Retirer ce livre de la liste de lecture ?');">
    Retirer de la liste
</a>

</div>

<hr>

<?php endforeach; ?>

<?php else: ?>

<p>Aucun livre dans votre liste de lecture.</p>

<?php endif; ?>

</main>

<footer>

<p>&copy; 2026 Univers des Livres - Tous droits réservés.</p>

</footer>

<script src="js/script.js"></script>

</body>

</html>