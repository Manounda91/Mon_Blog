<?php
// Lignes temporaires pour le débogage (à laisser actives pour l'instant)
error_reporting(E_ALL); 
ini_set('display_errors', 1);

// Inclut le fichier de connexion (config.php)
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil du Blog - Mon Projet d'Évaluation</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <header>
        <h1>Mon Super Blog d'Évaluation</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="admin.php">Administration</a> 
        </nav>
    </header>

    <div class="content-wrapper">
        <aside id="sidebar">
            <h3>Filtrer par Catégories</h3>
            <ul id="category-list">
                <li><a href="#" data-category="all">Toutes</a></li>
                <li><a href="#" data-category="sql">Base de Données</a></li>
                <li><a href="#" data-category="method">Méthode</a></li>
                <li><a href="#" data-category="dev">Développement</a></li>
            </ul>
        </aside>

        <main id="articles-list">
            <h2>Derniers Articles</h2>
            
            <?php include 'list_articles.php'; ?>
            
        </main>
    </div>

    <footer>
        <p>&copy; 2025 Mon Blog. Tous droits réservés.</p>
    </footer>
    
    <script src="script.js"></script> 
</body>
</html>
<?php 
// Fermeture unique de la connexion à la BDD
if (isset($mysqli) && $mysqli) {
    $mysqli->close();
}
?>
