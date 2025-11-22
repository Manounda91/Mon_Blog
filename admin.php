<?php
error_reporting(E_ALL); 
ini_set('display_errors', 1);

require_once "config.php";

$categories = [];
$message = ''; 

$cat_query = "SELECT id, name FROM categories ORDER BY name ASC";
if ($result = $mysqli->query($cat_query)) {
    $categories = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? '');
    $content = trim($_POST["content"] ?? '');
    $user_id = 1; 
    $selected_categories = $_POST["categories"] ?? []; 

    if (empty($title) || empty($content)) {
        $message = '<p style="color: red;">Veuillez remplir le titre et le contenu.</p>';
    } else {
        $sql_article_insert = "INSERT INTO articles (user_id, title, content, created_at) VALUES (?, ?, ?, NOW())";
        
        if($stmt = $mysqli->prepare($sql_article_insert)){
            $stmt->bind_param("iss", $user_id, $title, $content); 
            
            if ($stmt->execute()) {
                $new_article_id = $mysqli->insert_id; 
                if (!empty($selected_categories)) {
                    $sql_cat_insert = "INSERT INTO article_category (article_id, category_id) VALUES (?, ?)";
                    if ($stmt_cat = $mysqli->prepare($sql_cat_insert)) {
                        foreach ($selected_categories as $cat_id) {
                            $cat_id = (int)$cat_id;
                            $stmt_cat->bind_param("ii", $new_article_id, $cat_id);
                            $stmt_cat->execute();
                        }
                        $stmt_cat->close();
                    }
                }
                header("location: index.php?status=success");
                exit();
                
            } else {
                $message = '<p style="color: red;">Erreur lors de l\'insertion de l\'article: ' . $stmt->error . '</p>';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration du Blog</title>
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

    <main id="admin-panel">
        <h2>Créer un Nouvel Article</h2>
        <?php echo $message; ?>
        
        <form id="new-article-form" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            
            <label for="title">Titre de l'Article :</label>
            <input type="text" id="title" name="title" required>

            <label for="content">Contenu de l'Article :</label>
            <textarea id="content" name="content" rows="15" required></textarea>

            <label for="categories">Catégories (Sélection Multiple) :</label>
            <select id="categories" name="categories[]" multiple required>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['id']); ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="" disabled>Aucune catégorie trouvée</option>
                <?php endif; ?>
            </select>
            
            <button type="submit" class="read-more" style="background-color: green;">Publier l'Article</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2025 Mon Blog. Tous droits réservés.</p>
    </footer>
</body>
</html>
<?php 
if (isset($mysqli) && $mysqli) {
    $mysqli->close();
}
?>