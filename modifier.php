<?php
require 'config.php';

$id = $_GET['id'];

if(isset($_POST['modifier'])){

$titre = $_POST['titre'];
$auteur = $_POST['auteur'];
$description = $_POST['description'];
$maison = $_POST['maison_edition'];
$nombre = $_POST['nombre_exemplaire'];

$sql = "UPDATE livres SET
titre=?,
auteur=?,
description=?,
maison_edition=?,
nombre_exemplaire=?
WHERE id=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
$titre,
$auteur,
$description,
$maison,
$nombre,
$id
]);

header("Location: admin.php");
exit();
}

$stmt = $pdo->prepare("SELECT * FROM livres WHERE id=?");
$stmt->execute([$id]);
$livre = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Modifier un livre</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<h2>Modifier le livre</h2>

<form method="POST">

<input type="text" name="titre" value="<?= $livre['titre']; ?>" required><br><br>

<input type="text" name="auteur" value="<?= $livre['auteur']; ?>" required><br><br>

<textarea name="description" required><?= $livre['description']; ?></textarea><br><br>

<input type="text" name="maison_edition" value="<?= $livre['maison_edition']; ?>" required><br><br>

<input type="number" name="nombre_exemplaire" value="<?= $livre['nombre_exemplaire']; ?>" required><br><br>

<button type="submit" name="modifier">

Modifier

</button>

</form>

</body>

</html>