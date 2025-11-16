<?php
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM clients");
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Contenu de la table clients :</h2>";
    echo "<pre>";
    print_r($clients);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>