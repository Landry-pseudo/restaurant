<?php 
session_start();

// Inclure le fichier de connexion à la base de données
require_once 'config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    try {
        // Vérification de l'existence de l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($client) {
            // Debug: Afficher les informations récupérées (à retirer en production)
            // echo "<pre>Client trouvé: "; print_r($client); echo "</pre>";
            
            // Vérification du mot de passe
            if (password_verify($password, $client['mot_de_passe'])) {
                // Connexion réussie
                $_SESSION['client_id'] = $client['id'];
                $_SESSION['client_nom'] = $client['nom'];
                $_SESSION['client_prenom'] = $client['prenom'];
                $_SESSION['client_email'] = $client['email'];
                
                // Debug: Vérifier les variables de session
                // echo "<pre>Session: "; print_r($_SESSION); echo "</pre>";
                
                // Redirection vers l'espace client
                header('Location: client_dashboard.php');
                exit();
            } else {
                $error_message = "Mot de passe incorrect.";
            }
        } else {
            $error_message = "Aucun compte trouvé avec cet email.";
        }
    } catch (PDOException $e) {
        $error_message = "Erreur de connexion : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Client - Le Gourmet Français</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #d4af37;
            --secondary-color: #8b0000;
            --dark-color: #1a1a1a;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Playfair Display', serif;
            background-color: #f9f9f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background-color: rgba(26, 26, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-family: 'Dancing Script', cursive;
            font-size: 28px;
            color: var(--primary-color) !important;
        }
        
        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--secondary-color), #600000);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        
        .login-header h2 {
            font-family: 'Playfair Display', serif;
            margin: 0;
            font-weight: 700;
        }
        
        .login-header p {
            opacity: 0.8;
            margin: 10px 0 0;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        
        .input-group-text {
            background: white;
            border-radius: 8px 0 0 8px;
            border: 1px solid #ddd;
            border-right: none;
        }
        
        .btn-login {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background-color: #c9971e;
            transform: translateY(-2px);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        
        .divider span {
            padding: 0 10px;
            color: #777;
        }
        
        .login-footer {
            text-align: center;
            padding: 20px 0 0;
        }
        
        .login-footer a {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .login-footer a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 8px;
            padding: 12px 15px;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 30px 0;
            margin-top: auto;
        }
        
        .debug-info {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-cup-hot-fill me-2"></i>Le Gourmet Français
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#reservation">Réservation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="login-card">
                        <div class="login-header">
                            <h2>Espace Client</h2>
                            <p>Connectez-vous à votre compte</p>
                        </div>
                        <div class="login-body">
                            <?php if (isset($error_message)): ?>
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $error_message; ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Instructions de débogage -->
                            <div class="debug-info">
                                <strong>Pour tester :</strong><br>
                                - Vérifiez que votre table 'clients' existe<br>
                                - Assurez-vous que le mot de passe est haché avec password_hash()
                            </div>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Adresse email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" required placeholder="votre@email.com">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label">Mot de passe</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" required placeholder="Votre mot de passe">
                                    </div>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember">
                                    <label class="form-check-label" for="remember">Se souvenir de moi</label>
                                </div>
                                <button type="submit" class="btn btn-login">Se connecter</button>
                                
                                <div class="divider">
                                    <span>Ou</span>
                                </div>
                                
                                <div class="text-center">
                                    <p>Vous n'avez pas de compte ? <a href="register_client.php">Créer un compte</a></p>
                                    <p><a href="forgot_password.php">Mot de passe oublié ?</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h3 class="text-gold mb-4">Le Gourmet Français</h3>
                    <p>Une expérience gastronomique exceptionnelle au cœur de Paris, alliant tradition et innovation culinaire.</p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-gold mb-4">Horaires d'ouverture</h5>
                    <p>Lundi - Vendredi: 11h30 - 14h30, 19h - 22h30</p>
                    <p>Samedi - Dimanche: 12h - 15h, 19h - 23h</p>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-gold mb-4">Suivez-nous</h5>
                    <div class="d-flex">
                        <a href="#" class="social-icon me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-tripadvisor"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2023 Le Gourmet Français. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white me-3">Mentions légales</a>
                    <a href="#" class="text-white">Politique de confidentialité</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>