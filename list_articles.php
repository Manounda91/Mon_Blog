<?php
// Lignes temporaires pour le débogage (à laisser actives pour l'instant)
error_reporting(E_ALL); 
ini_set('display_errors', 1);

// Inclut le fichier de connexion (config.php)
// Note: config.php doit être inclus ici OU dans index.php, mais pas les deux !
if (!isset($mysqli)) {
    require_once "config.php";
}

// REQUÊTE AVEC JOINTURE POUR RÉCUPÉRER L'AUTEUR (u.username)
$sql = "SELECT 
            a.id, a.title, a.content, a.created_at, u.username 
        FROM articles a
        JOIN users u ON a.user_id = u.id
        ORDER BY a.created_at DESC";

if($result = $mysqli->query($sql)){
    if($result->num_rows > 0){
        // Début de la boucle sur les résultats (chaque résultat est $row)
        while($row = $result->fetch_assoc()){
            
            // AFFICHAGE DYNAMIQUE HTML (Utilise $row)
            echo '<article class="article-card">';
            echo '    <h3>' . htmlspecialchars($row["title"]) . '</h3>';
            echo '    <p class="summary">' . substr(htmlspecialchars($row["content"]), 0, 150) . '...</p>';
            
            // AFFICHAGE DE L'AUTEUR DYNAMIQUE 
            echo '    <p class="meta">Publié par <strong>' . htmlspecialchars($row["username"]) . '</strong> le ' . date('d/m/Y', strtotime($row["created_at"])) . '</p>';
            
            echo '    <a href="article.php?id=' . $row["id"] . '" class="read-more">Lire la suite →</a>';
            echo '</article>';
        }
        $result->free();
    } else{
        echo "<p>Aucun article n'a été trouvé.</p>";
    }
} else{
    echo "ERREUR: Impossible d'exécuter la requête $sql. " . $mysqli->error;
}
?>