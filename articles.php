<?php
// 🛑 Lignes temporaires pour le débogage. À retirer quand tout fonctionne.
error_reporting(E_ALL); 
ini_set('display_errors', 1); 

// Inclut le fichier de connexion et établit la connexion $mysqli
require_once "config.php";

$article = [];
$categories = [];
$comments = [];
$article_id = null;

// Vérifie si un ID d'article est passé dans l'URL
if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $article_id = trim($_GET["id"]);

    // 1. Requête pour l'Article principal et son Auteur (Jointure N-1)
    $sql_article = "SELECT a.*, u.username 
                    FROM articles a 
                    JOIN users u ON a.user_id = u.id 
                    WHERE a.id = ?";

    if($stmt = $mysqli->prepare($sql_article)){
        $stmt->bind_param("i", $article_id); 
        $stmt->execute();
        $result_article = $stmt->get_result();

        if($result_article->num_rows == 1){
            $article = $result_article->fetch_assoc();
        } else {
            // Si l'article n'existe pas, redirection
            header("location: index.php");
            exit();
        }
        $stmt->close();
    }
    
    // 2. Récupère les Catégories (Jointure N-M)
    $sql_categories = "SELECT c.name FROM categories c
                       JOIN article_category ac ON c.id = ac.category_id
                       WHERE ac.article_id = ?";
    
    $result_categories = $mysqli->prepare($sql_categories);
    $result_categories->bind_param("i", $article_id);
    $result_categories->execute();
    $categories = $result_categories->get_result()->fetch_all(MYSQLI_ASSOC);
    $result_categories->close();


    // 3. Récupère les Commentaires
    $sql_comments = "SELECT author_name, comment_text, created_at FROM comments WHERE article_id = ?";
    
    $result_comments = $mysqli->prepare($sql_comments);
    $result_comments->bind_param("i", $article_id);
    $result_comments->execute();
    $comments = $result_comments->get_result()->fetch_all(MYSQLI_ASSOC);
    $result_comments->close();

} else {
    // Si aucun ID n'est fourni, redirection
    header("location: index.php");
    exit();
}
// LA CONNEXION EST FERMÉE EN BAS DU FICHIER (dans le bloc après le HTML)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['title'] ?? 'Article non trouvé'); ?></title>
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

    <main id="article-content">
        <section class="full-article">
            <h2><?php echo htmlspecialchars($article['title'] ?? 'Article non trouvé'); ?></h2>
            <p class="meta">
                Publié par <strong><?php echo htmlspecialchars($article['username'] ?? 'Auteur inconnu'); ?></strong> 
                le <?php echo date('d/m/Y', strtotime($article['created_at'] ?? 'now')); ?>
            </p>

            <div class="categories-tags">
                <?php if (isset($categories)) foreach ($categories as $cat): ?>
                    <span class="tag"><?php echo htmlspecialchars($cat['name']); ?></span>
                <?php endforeach; ?>
            </div>
            
            <div class="content">
                <p><?php echo nl2br(htmlspecialchars($article['content'] ?? 'Contenu introuvable.')); ?></p>
            </div>
        </section>

        <section class="comments-section">
            <h3><?php echo count($comments ?? []) ?> Commentaire(s)</h3>
            
            <form id="comment-form">
                <h4>Ajouter un commentaire</h4>
                <label for="author">Votre Nom :</label>
                <input type="text" id="author" name="author_name" required><br><br>
                
                <label for="comment-text">Commentaire :</label><br>
                <textarea id="comment-text" name="comment_text" rows="4" required></textarea><br><br>
                
                <button type="submit" class="read-more">Envoyer</button>
            </form>

            <div class="comment-list">
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $comment): ?>
                        <article class="comment">
                            <p class="comment-author">
                                <strong><?php echo htmlspecialchars($comment['author_name']); ?></strong> 
                                (<?php echo date('d/m/Y', strtotime($comment['created_at'])); ?>)
                            </p>
                            <p><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Soyez le premier à commenter !</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Mon Blog. Tous droits réservés.</p>
    </footer>
</body>
</html>
<?php
// FERMETURE UNIQUE DE LA CONNEXION APRÈS TOUT L'AFFICHAGE
// La connexion est gérée par le premier bloc PHP, elle est fermée ici à la fin du fichier.
// $mysqli est défini dans config.php
if (isset($mysqli) && $mysqli) {
    $mysqli->close();
}
?>