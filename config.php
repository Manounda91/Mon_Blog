<?php
// Définit les constantes de connexion à la base de données
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Utilisateur par défaut de XAMPP
define('DB_PASSWORD', '');     // Mot de passe par défaut de XAMPP (laissez vide)
define('DB_NAME', 'mon_blog'); // <<-- CRUCIAL : REMPLACEZ CE NOM !

// Tente de se connecter à la base de données MySQL 
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Vérifie la connexion
if($mysqli === false){
    die("ERREUR: Impossible de se connecter à la base de données. Veuillez vérifier config.php. " . $mysqli->connect_error);
}
?>