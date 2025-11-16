<?php
// init_admin.php
require_once 'config.php';

$nom = 'Administrateur Principal';
$email = 'admin@restaurant.fr';
$mot_de_passe = 'admin123';
$mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

try {
    // Vérifier si l'admin existe déjà
    $requete = $pdo->prepare("SELECT id FROM administrateurs WHERE email = ?");
    $requete->execute([$email]);
    
    if ($requete->rowCount() > 0) {
        // Mettre à jour le mot de passe
        $requete = $pdo->prepare("UPDATE administrateurs SET mot_de_passe = ? WHERE email = ?");
        $requete->execute([$mot_de_passe_hache, $email]);
        echo "Mot de passe administrateur mis à jour avec succès!<br>";
    } else {
        // Créer un nouvel admin
        $requete = $pdo->prepare("INSERT INTO administrateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
        $requete->execute([$nom, $email, $mot_de_passe_hache]);
        echo "Administrateur créé avec succès!<br>";
    }
    
    echo "Email: " . $email . "<br>";
    echo "Mot de passe: " . $mot_de_passe . "<br>";
    echo "<a href='login_admin.php'>Se connecter</a>";
    
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>