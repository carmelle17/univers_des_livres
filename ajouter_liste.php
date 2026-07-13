<?php
require 'config.php';

if (isset($_GET['id'])) {

    $id_livre = $_GET['id'];
    $id_lecteur = 2; // Lecteur de test

    // Vérifier si le livre est déjà dans la liste de lecture
    $verif = $pdo->prepare("SELECT * FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
    $verif->execute([$id_livre, $id_lecteur]);

    if ($verif->rowCount() == 0) {

        $stmt = $pdo->prepare("INSERT INTO liste_lecture (id_livre, id_lecteur) VALUES (?, ?)");
        $stmt->execute([$id_livre, $id_lecteur]);

    }
}

header("Location: wishlist.php");
exit;
?>