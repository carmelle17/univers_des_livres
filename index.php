<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Univers des Livres</title>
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

<section class="welcome">

<h2>Bienvenue sur Univers des Livres</h2>

<p>
    <strong>Univers des Livres</strong> est une bibliothèque en ligne qui vous permet de rechercher des livres par titre ou par auteur, de consulter leurs informations détaillées, de les ajouter à votre liste de lecture et de gérer facilement votre collection grâce aux fonctionnalités d'ajout, de modification et de suppression.
</p>

</section>

<section class="search">

<form action="results.php" method="GET">

<input type="text" name="search" placeholder="🔍 Rechercher un livre ou un auteur">

<button type="submit">
Rechercher
</button>

</form>

</section>
<section class="services">

<div>

<h3>📚 Grande collection</h3>

<p>Des livres de plusieurs auteurs disponibles.</p>

</div>

<div>

<h3>🔍 Recherche rapide</h3>

<p>Retrouvez facilement un livre.</p>

</div>

<div>

<h3>❤️ Liste de lecture</h3>

<p>Ajoutez vos livres préférés.</p>

</div>

<div>

<h3>⚙️ Gestion</h3>

<p>Ajoutez, modifiez et supprimez des livres.</p>

</div>

</section>

<section class="books">

<div class="book">

<img src="images/petit_prince.jpg" alt="Le Petit Prince">

<h3>Le Petit Prince</h3>

<p>Antoine de Saint-Exupéry</p>

<a href="details.php?id=1">
Voir les détails
</a>

</div>

<div class="book">

<img src="images/etranger.jpg" alt="L'Étranger">

<h3>L'Étranger</h3>

<p>Albert Camus</p>

<a href="details.php?id=2">
Voir les détails
</a>

</div>

<div class="book">

<img src="images/les_miserables.jpg" alt="Les Misérables">

<h3>Les Misérables</h3>

<p>Victor Hugo</p>

<a href="details.php?id=3">
Voir les détails
</a>

</div>

<div class="book">

<img src="images/notre_dame_paris.jpg" alt="Notre-Dame de Paris">

<h3>Notre-Dame de Paris</h3>

<p>Victor Hugo</p>

<a href="details.php?id=4">
Voir les détails
</a>

</div>

<div class="book">

<img src="images/harry_potter.jpg" alt="Harry Potter">

<h3>Harry Potter à l'école des sorciers</h3>

<p>J. K. Rowling</p>

<a href="details.php?id=5">
Voir les détails
</a>

</div>

</section>

</main>

<footer>

<p>
&copy; 2026 Univers des Livres - Tous droits réservés.
</p>

</footer>
<script src="js/script.js"></script>

</body>
</html> 