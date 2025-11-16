<?php
// login_admin.php
session_start();

// Rediriger vers le dashboard si déjà connecté
if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
    header('Location: dashboard_admin.php');
    exit;
}

// Inclure le fichier de configuration
require_once 'config.php';

$erreur = '';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = securiser($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    if (!empty($email) && !empty($mot_de_passe)) {
        // Vérifier les identifiants dans la table administrateurs
        try {
            $requete = $pdo->prepare("SELECT * FROM administrateurs WHERE email = ?");
            $requete->execute([$email]);
            $admin = $requete->fetch();
            
            // ...
            if ($admin) {
                // DEBUG: Afficher les informations de débogage
                echo "<!-- Debug: ";
                echo "Mot de passe fourni: " . $mot_de_passe . " | ";
                echo "Mot de passe hashé en DB: " . $admin['mot_de_passe'] . " | ";
                echo "Résultat verification: " . (password_verify($mot_de_passe, $admin['mot_de_passe']) ? 'true' : 'false');
                echo " -->";
                
                // Vérifier le mot de passe
                if (password_verify($mot_de_passe, $admin['mot_de_passe'])) {
                    $_SESSION['admin_connecte'] = true;
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_nom'] = $admin['nom'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_role'] = 'administrateur';
                    
                    header('Location: dashboard_admin.php');
                    exit;
                } else {
                    $erreur = "Mot de passe incorrect.";
                }
            } else {
                $erreur = "Aucun administrateur trouvé avec cet email.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur de connexion: " . $e->getMessage();
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Gestion Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8cmVzdGF1cmFudHxlbnwwfHwwfHw%3D&w=1000&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-container">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock" style="font-size: 3rem;"></i>
                        <h2>Espace Administrateur</h2>
                        <p class="lead">Le Gourmet Français</p>
                    </div>
                    
                    <?php if (!empty($erreur)): ?>
                    <div class="alert alert-danger"><?= $erreur ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email administrateur</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="mot_de_passe" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="../index.php" class="text-white">Retour à l'accueil</a> | 
                        <a href="login_gerant.php" class="text-white">Espace gérant</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>