<?php
require 'config.php';

if (isset($_GET['id'])) {

    $id_livre = $_GET['id'];
    $id_lecteur = 1; // Lecteur de test

    $stmt = $pdo->prepare("DELETE FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
    $stmt->execute([$id_livre, $id_lecteur]);
}

header("Location: wishlist.php");
exit;
?>