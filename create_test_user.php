<?php
require_once 'config.php';

// Créer un utilisateur de test
$email = "admin@gmail.com";
$password = "admin123";
$nom = "christian";
// $prenom = "minfoumou";
$mot_de_passe_hache = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO administrateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $email, $mot_de_passe_hache]);
    
    echo "Utilisateur de test créé :<br>";
    echo "Email: $email<br>";
    echo "Mot de passe: $password<br>";
    echo "Mot de passe haché: $mot_de_passe_hache";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>