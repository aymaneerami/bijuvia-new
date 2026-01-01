<?php
// Charger les variables d'environnement
require_once '../vendor/autoload.php';  // Assurez-vous que le chemin vers l'autoloader est correct
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');  // Charger le .env depuis la racine du projet
$dotenv->load();

// Connexion à la base de données avec PDO
$host = "localhost"; // Vous pouvez aussi utiliser $_ENV['DB_HOST'] si vous avez défini cette variable dans votre .env
$dbname = "bijuvia"; // Nom de la base de données
$username = "root";
$password = ""; // Mot de passe de la base de données, vide par défaut pour XAMPP


try {
    // Créer une instance PDO pour la connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activation du mode d'erreur
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
?>
