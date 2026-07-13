<?php
include("config.php");

// Ajouter un livre
if (isset($_POST['ajouter'])) {

    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $description = $_POST['description'];
    $maison = $_POST['maison_edition'];
    $nombre = $_POST['nombre_exemplaire'];

    $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titre, $auteur, $description, $maison, $nombre]);

    header("Location: admin.php");
    exit;
}

// Afficher les livres
$stmt = $pdo->query("SELECT * FROM livres");
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration - Univers des Livres</title>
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

<h2>Gestion des livres</h2>

<form method="POST">

<input
type="text"
name="titre"
placeholder="Titre"
required>

<br><br>

<input
type="text"
name="auteur"
placeholder="Auteur"
required>

<br><br>

<textarea
name="description"
placeholder="Description"
required></textarea>

<br><br>

<input
type="text"
name="maison_edition"
placeholder="Maison d'édition"
required>

<br><br>

<input
type="number"
name="nombre_exemplaire"
placeholder="Nombre d'exemplaires"
required>

<br><br>

<button
type="submit"
name="ajouter">
Ajouter le livre
</button>

</form>

<hr><br>

<h2>Liste des livres</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Titre</th>
<th>Auteur</th>
<th>Description</th>
<th>Maison d'édition</th>
<th>Exemplaires</th>
<th>Actions</th>
</tr>

<?php foreach ($livres as $livre): ?>

<tr>

<td><?= $livre['id']; ?></td>
<td><?= htmlspecialchars($livre['titre']); ?></td>
<td><?= htmlspecialchars($livre['auteur']); ?></td>
<td><?= htmlspecialchars($livre['description']); ?></td>
<td><?= htmlspecialchars($livre['maison_edition']); ?></td>
<td><?= $livre['nombre_exemplaire']; ?></td>

<td>
<a href="modifier.php?id=<?= $livre['id']; ?>">Modifier</a> |
<a href="supprimer.php?id=<?= $livre['id']; ?>">Supprimer</a>
</td>

</tr>

<?php endforeach; ?>

</table>

</main>

<footer>
<p>&copy; 2026 Univers des Livres - Tous droits réservés.</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>