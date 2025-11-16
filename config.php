<?php
// config.php - Configuration de la base de données et paramètres

// Désactiver l'affichage des erreurs en production
error_reporting(0);
ini_set('display_errors', 0);

// Paramètres de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_restaurant');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion à la base de données
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données: ' . $e->getMessage());
}

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté en tant qu'admin
function est_connecte() {
    return isset($_SESSION['admin_connecte']) && 
           $_SESSION['admin_connecte'] === true && 
           $_SESSION['admin_role'] === 'administrateur';
}

// Rediriger vers la page de connexion si non connecté
function verifier_connexion() {
    if (!est_connecte()) {
        header('Location: login_admin.php');
        exit;
    }
}

// Fonction pour sécuriser les données
function securiser($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>