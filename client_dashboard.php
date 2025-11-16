<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['client_id'])) {
    header('Location: login_client.php');
    exit();
}

// Récupérer les informations de l'utilisateur
$client_id = $_SESSION['client_id'];
$client_nom = $_SESSION['client_nom'];
$client_prenom = $_SESSION['client_prenom'];
$client_email = $_SESSION['client_email'];

// Récupérer les commandes du client
$commandes = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM commandes_client WHERE client_id = ? ORDER BY date_commande DESC");
    $stmt->execute([$client_id]);
    $commandes = $stmt->fetchAll();
} catch (PDOException $e) {
    $message_commande = "Erreur lors de la récupération des commandes: " . $e->getMessage();
}

// Récupérer les réservations du client
$reservations = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE client_id = ? ORDER BY date_reservation DESC");
    $stmt->execute([$client_id]);
    $reservations = $stmt->fetchAll();
} catch (PDOException $e) {
    $message_reservation = "Erreur lors de la récupération des réservations: " . $e->getMessage();
}

// Traitement de la déconnexion
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header('Location: login_client.php');
    exit();
}

// Récupérer les plats disponibles
$plats = [];
try {
    $plats = $pdo->query("SELECT * FROM plats WHERE disponible = 1 ORDER BY nom")->fetchAll();
} catch (PDOException $e) {
    $message_plats = "Erreur lors de la récupération des plats: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Restaurant - Espace Client</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #d4af37;
            --secondary-color: #8b0000;
            --background-color: #f9f5eb;
            --text-color: #333;
            --light-color: #fff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background-color: var(--secondary-color);
            color: var(--light-color);
            padding: 20px 0;
            box-shadow: var(--shadow);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }
        
        .btn-deconnexion {
            background-color: transparent;
            border: 1px solid var(--light-color);
            color: var(--light-color);
            padding: 8px 15px;
            margin-left: 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 14px;
        }
        
        .btn-deconnexion:hover {
            background-color: var(--light-color);
            color: var(--secondary-color);
        }
        
        nav {
            background-color: var(--primary-color);
            padding: 10px 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            justify-content: center;
        }
        
        .nav-links li {
            margin: 0 15px;
        }
        
        .nav-links a {
            color: var(--light-color);
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .section {
            padding: 40px 0;
            display: none;
        }
        
        .section.active {
            display: block;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--secondary-color);
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        /* Menu Styles */
        .menu-categories {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .category-btn {
            background-color: var(--light-color);
            border: 1px solid var(--primary-color);
            padding: 8px 15px;
            margin: 5px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-btn.active, .category-btn:hover {
            background-color: var(--primary-color);
            color: var(--light-color);
        }
        
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .menu-item {
            background-color: var(--light-color);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
            position: relative;
        }
        
        .menu-item:hover {
            transform: translateY(-5px);
        }
        
        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .menu-item-content {
            padding: 15px;
        }
        
        .menu-item-title {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .menu-item-desc {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .menu-item-price {
            font-weight: bold;
            color: var(--primary-color);
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .add-to-cart {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .add-to-cart:hover {
            background-color: #6d0000;
        }
        
        /* Commandes Styles */
        .commandes-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .commande-card {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
        }
        
        .commande-numero {
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }
        
        .commande-details {
            margin-bottom: 15px;
        }
        
        .commande-statut {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .statut-en_attente {
            background-color: #fef5e7;
            color: #f39c12;
        }
        
        .statut-confirmee {
            background-color: #e6f7ee;
            color: #00a65a;
        }
        
        .statut-en_preparation {
            background-color: #e6f0ff;
            color: #3498db;
        }
        
        .statut-pret {
            background-color: #f0f7ff;
            color: #2980b9;
        }
        
        .statut-livree {
            background-color: #e6f7ee;
            color: #27ae60;
        }
        
        .statut-annulee {
            background-color: #fde8e8;
            color: #e74c3c;
        }
        
        /* Reservations Styles */
        .reservations-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .reservation-card {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
        }
        
        .reservation-date {
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }
        
        .reservation-details {
            margin-bottom: 15px;
        }
        
        .reservation-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-confirmed {
            background-color: #e6f7ee;
            color: #00a65a;
        }
        
        .status-pending {
            background-color: #fef5e7;
            color: #f39c12;
        }
        
        .status-cancelled {
            background-color: #fde8e8;
            color: #e74c3c;
        }
        
        .btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: var(--primary-color);
            color: var(--light-color);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #c9971e;
        }
        
        .btn-secondary {
            background-color: #6c757d;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        /* Messaging Styles */
        .messaging-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }
        
        .conversation-list {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 15px;
            box-shadow: var(--shadow);
            max-height: 500px;
            overflow-y: auto;
        }
        
        .conversation-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        
        .conversation-item:hover {
            background-color: #f5f5f5;
        }
        
        .conversation-item.active {
            background-color: #f0f7ff;
        }
        
        .message-container {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 15px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            height: 500px;
        }
        
        .message-history {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 4px;
        }
        
        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            max-width: 80%;
        }
        
        .message.received {
            background-color: #f0f7ff;
            align-self: flex-start;
        }
        
        .message.sent {
            background-color: #e6f7ee;
            align-self: flex-end;
            margin-left: auto;
        }
        
        .message-input {
            display: flex;
        }
        
        .message-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px 0 0 4px;
        }
        
        .message-input button {
            border-radius: 0 4px 4px 0;
        }
        
        /* Discounts Styles */
        .discounts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .discount-card {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }
        
        .discount-badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: var(--secondary-color);
            color: var(--light-color);
            padding: 5px 10px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .discount-title {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .discount-desc {
            margin-bottom: 15px;
            color: #666;
        }
        
        .discount-code {
            font-family: monospace;
            background-color: #f5f5f5;
            padding: 5px 10px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 25px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Panier Styles */
        .cart-container {
            position: fixed;
            top: 100px;
            right: 20px;
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 15px;
            box-shadow: var(--shadow);
            width: 300px;
            z-index: 1000;
            display: none;
        }
        
        .cart-container.active {
            display: block;
        }
        
        .cart-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 15px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            margin: 0 10px;
        }
        
        .cart-item-quantity button {
            background-color: #f0f0f0;
            border: none;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            cursor: pointer;
        }
        
        .cart-item-quantity span {
            margin: 0 10px;
        }
        
        .cart-total {
            font-weight: bold;
            text-align: right;
            margin-bottom: 15px;
        }
        
        .cart-actions {
            display: flex;
            justify-content: space-between;
        }
        
        footer {
            background-color: var(--secondary-color);
            color: var(--light-color);
            padding: 30px 0;
            text-align: center;
            margin-top: 40px;
        }
        
        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .social-links {
            margin: 15px 0;
        }
        
        .social-links a {
            color: var(--light-color);
            margin: 0 10px;
            font-size: 20px;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .user-info {
                margin-top: 15px;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-links li {
                margin: 5px 0;
            }
            
            .messaging-container {
                grid-template-columns: 1fr;
            }
            
            .cart-container {
                position: fixed;
                top: auto;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-utensils"></i>
                <span>Le Gourmet Français</span>
            </div>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($client_nom . ' ' . $client_prenom); ?>&background=random" alt="Utilisateur">
                <span><?php echo htmlspecialchars($client_prenom . ' ' . $client_nom); ?></span>
                <a href="?deconnexion=true" class="btn-deconnexion">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <ul class="nav-links">
                <li><a href="#" data-section="menu">Menu</a></li>
                <li><a href="#" data-section="commandes">Mes Commandes</a></li>
                <li><a href="#" data-section="reservations">Mes Réservations</a></li>
                <li><a href="#" data-section="messaging">Messagerie</a></li>
                <li><a href="#" data-section="discounts">Mes Remises</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="container">
        <!-- Section Menu -->
        <section id="menu" class="section active">
            <h2 class="section-title">Notre Menu</h2>
            
            <div class="menu-categories">
                <button class="category-btn active" data-category="all">Tous</button>
                <button class="category-btn" data-category="entrees">Entrées</button>
                <button class="category-btn" data-category="plats">Plats Principaux</button>
                <button class="category-btn" data-category="desserts">Desserts</button>
                <button class="category-btn" data-category="boissons">Boissons</button>
            </div>
            
            <div class="menu-items">
                <?php foreach ($plats as $plat): ?>
                <div class="menu-item" data-category="<?= htmlspecialchars($plat['categorie']) ?>">
                    <img src="<?= htmlspecialchars($plat['image_url'] ?? 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80') ?>" alt="<?= htmlspecialchars($plat['nom']) ?>">
                    <div class="menu-item-content">
                        <h3 class="menu-item-title"><?= htmlspecialchars($plat['nom']) ?></h3>
                        <p class="menu-item-desc"><?= htmlspecialchars($plat['description']) ?></p>
                        <div class="menu-item-price"><?= number_format($plat['prix'], 2) ?> €</div>
                        <button class="add-to-cart" data-plat-id="<?= $plat['id'] ?>" data-plat-nom="<?= htmlspecialchars($plat['nom']) ?>" data-plat-prix="<?= $plat['prix'] ?>">
                            <i class="fas fa-shopping-cart"></i> Ajouter au panier
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Section Commandes -->
        <section id="commandes" class="section">
            <h2 class="section-title">Mes Commandes</h2>
            
            <div class="commandes-list">
                <?php if (count($commandes) > 0): ?>
                    <?php foreach ($commandes as $commande): ?>
                    <div class="commande-card">
                        <div class="commande-numero">Commande #<?= htmlspecialchars($commande['numero_commande']) ?></div>
                        <div class="commande-details">
                            <p><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></p>
                            <p><strong>Plats:</strong> <?= htmlspecialchars($commande['plats']) ?></p>
                            <p><strong>Montant:</strong> <?= number_format($commande['montant_total'], 2) ?> €</p>
                            <?php if (!empty($commande['notes'])): ?>
                            <p><strong>Notes:</strong> <?= htmlspecialchars($commande['notes']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="commande-statut statut-<?= $commande['statut'] ?>">
                                <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Vous n'avez pas encore passé de commande.</p>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- Section Réservations -->
        <section id="reservations" class="section">
            <h2 class="section-title">Mes Réservations</h2>
            
            <div class="reservations-list">
                <?php if (count($reservations) > 0): ?>
                    <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-card">
                        <div class="reservation-date"><?= date('d/m/Y H:i', strtotime($reservation['date_reservation'])) ?></div>
                        <div class="reservation-details">
                            <p><strong><?= $reservation['nombre_personnes'] ?> personnes</strong></p>
                            <?php if (!empty($reservation['notes'])): ?>
                            <p>Note: <?= htmlspecialchars($reservation['notes']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <?php
                            $status_class = '';
                            if ($reservation['statut'] == 'confirmee') {
                                $status_class = 'status-confirmed';
                            } elseif ($reservation['statut'] == 'annulee') {
                                $status_class = 'status-cancelled';
                            } else {
                                $status_class = 'status-pending';
                            }
                            ?>
                            <span class="reservation-status <?= $status_class ?>">
                                <?= ucfirst($reservation['statut']) ?>
                            </span>
                        </div>
                        <div class="form-actions" style="margin-top: 15px;">
                            <?php if ($reservation['statut'] == 'en_attente'): ?>
                            <button class="btn btn-secondary">Modifier</button>
                            <button class="btn annuler-reservation" data-id="<?= $reservation['id'] ?>">Annuler</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Vous n'avez pas encore de réservation.</p>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button class="btn" id="new-reservation-btn">Nouvelle Réservation</button>
            </div>
        </section>
        
        <!-- Section Messagerie -->
        <section id="messaging" class="section">
            <h2 class="section-title">Messagerie</h2>
            
            <div class="messaging-container">
                <div class="conversation-list">
                    <div class="conversation-item active">
                        <strong>Administrateur</strong>
                        <p>Bonjour, comment puis-je vous aider?</p>
                        <small>12 Oct, 10:30</small>
                    </div>
                    <div class="conversation-item">
                        <strong>Service Client</strong>
                        <p>Votre feedback nous intéresse</p>
                        <small>10 Oct, 14:15</small>
                    </div>
                </div>
                
                <div class="message-container">
                    <div class="message-history">
                        <div class="message received">
                            <p>Bonjour, comment puis-je vous aider?</p>
                            <small>12 Oct, 10:30</small>
                        </div>
                        <div class="message sent">
                            <p>J'aimerais modifier ma réservation du 15 octobre.</p>
                            <small>12 Oct, 10:35</small>
                        </div>
                        <div class="message received">
                            <p>Bien sûr, pour combien de personnes souhaitez-vous modifier?</p>
                            <small>12 Oct, 10:40</small>
                        </div>
                    </div>
                    
                    <div class="message-input">
                        <input type="text" placeholder="Tapez votre message...">
                        <button class="btn">Envoyer</button>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Section Remises -->
        <section id="discounts" class="section">
            <h2 class="section-title">Mes Remises</h2>
            
            <div class="discounts-grid">
                <!-- Discount 1 -->
                <div class="discount-card">
                    <div class="discount-badge">-15%</div>
                    <h3 class="discount-title">Offre de bienvenue</h3>
                    <p class="discount-desc">15% de réduction sur votre première commande</p>
                    <div class="discount-code">BIENVENUE15</div>
                    <p>Valide jusqu'au: 31/12/2023</p>
                </div>
                
                <!-- Discount 2 -->
                <div class="discount-card">
                    <div class="discount-badge">-10%</div>
                    <h3 class="discount-title">Anniversaire</h3>
                    <p class="discount-desc">10% de réduction pour fêter votre anniversaire</p>
                    <div class="discount-code">JOYEUXANNIV</div>
                    <p>Valide jusqu'au: 15/11/2023</p>
                </div>
                
                <!-- Discount 3 -->
                <div class="discount-card">
                    <div class="discount-badge">Menu à 25€</div>
                    <h3 class="discount-title">Menu Spécial</h3>
                    <p class="discount-desc">Menu entrée + plat + dessert à prix fixe</p>
                    <div class="discount-code">MENU25</div>
                    <p>Valide tous les midis du lundi au vendredi</p>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Panier -->
    <div class="cart-container" id="cart-container">
        <h3>Votre Panier</h3>
        <div class="cart-items" id="cart-items">
            <!-- Les éléments du panier seront ajoutés ici dynamiquement -->
        </div>
        <div class="cart-total" id="cart-total">
            Total: 0.00 €
        </div>
        <div class="cart-actions">
            <button class="btn btn-secondary" id="close-cart">Fermer</button>
            <button class="btn" id="checkout">Commander</button>
        </div>
    </div>
    
    <!-- Modal pour nouvelle réservation -->
    <div class="modal" id="reservation-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nouvelle Réservation</h3>
                <button class="close-modal">&times;</button>
            </div>
            <form id="reservation-form">
                <div class="form-group">
                    <label for="reservation-date">Date</label>
                    <input type="date" id="reservation-date" required>
                </div>
                <div class="form-group">
                    <label for="reservation-time">Heure</label>
                    <input type="time" id="reservation-time" required>
                </div>
                <div class="form-group">
                    <label for="reservation-guests">Nombre de personnes</label>
                    <select id="reservation-guests" required>
                        <option value="1">1 personne</option>
                        <option value="2">2 personnes</option>
                        <option value="3">3 personnes</option>
                        <option value="4">4 personnes</option>
                        <option value="5">5 personnes</option>
                        <option value="6">6 personnes</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reservation-notes">Notes spéciales</label>
                    <textarea id="reservation-notes" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary close-modal">Annuler</button>
                    <button type="submit" class="btn">Réserver</button>
                </div>
            </form>
        </div>
    </div>
    
    <footer>
        <div class="container footer-content">
            <p>© 2023 Le Gourmet Français. Tous droits réservés.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
            <p>Contact: +33 1 23 45 67 89 | contact@legourmet.fr</p>
        </div>
    </footer>

    <script>
        // Navigation entre les sections
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Masquer toutes les sections
                document.querySelectorAll('.section').forEach(section => {
                    section.classList.remove('active');
                });
                
                // Afficher la section correspondante
                const sectionId = this.getAttribute('data-section');
                document.getElementById(sectionId).classList.add('active');
                
                // Mettre à jour la navigation active
                document.querySelectorAll('.nav-links a').forEach(link => {
                    link.style.fontWeight = 'normal';
                });
                this.style.fontWeight = 'bold';
            });
        });
        
        // Filtrage des catégories de menu
        document.querySelectorAll('.category-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Mettre à jour les boutons actifs
                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                this.classList.add('active');
                
                // Filtrer les éléments du menu
                const category = this.getAttribute('data-category');
                document.querySelectorAll('.menu-item').forEach(item => {
                    if (category === 'all' || item.getAttribute('data-category') === category) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
        
        // Gestion de la modale de réservation
        const reservationModal = document.getElementById('reservation-modal');
        const newReservationBtn = document.getElementById('new-reservation-btn');
        const closeModalBtns = document.querySelectorAll('.close-modal');
        
        newReservationBtn.addEventListener('click', function() {
            reservationModal.classList.add('active');
        });
        
        closeModalBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                reservationModal.classList.remove('active');
            });
        });
        
        // Soumission du formulaire de réservation
        document.getElementById('reservation-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const date = document.getElementById('reservation-date').value;
            const time = document.getElementById('reservation-time').value;
            const guests = document.getElementById('reservation-guests').value;
            const notes = document.getElementById('reservation-notes').value;
            
            // Envoyer les données au serveur via AJAX
            fetch('traiter_reservation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    date: date,
                    time: time,
                    guests: guests,
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Réservation effectuée avec succès!');
                    reservationModal.classList.remove('active');
                    // Recharger la page pour afficher la nouvelle réservation
                    location.reload();
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la réservation.');
            });
        });
        
        // Simulation d'envoi de message
        document.querySelector('.message-input button').addEventListener('click', function() {
            const input = document.querySelector('.message-input input');
            const message = input.value.trim();
            
            if (message) {
                const messageHistory = document.querySelector('.message-history');
                const newMessage = document.createElement('div');
                newMessage.className = 'message sent';
                newMessage.innerHTML = `<p>${message}</p><small>Maintenant</small>`;
                messageHistory.appendChild(newMessage);
                
                // Faire défiler vers le bas
                messageHistory.scrollTop = messageHistory.scrollHeight;
                
                // Effacer le champ de saisie
                input.value = '';
                
                // Simuler une réponse après un délai
                setTimeout(() => {
                    const response = document.createElement('div');
                    response.className = 'message received';
                    response.innerHTML = '<p>Merci pour votre message. Nous vous répondrons sous peu.</p><small>Maintenant</small>';
                    messageHistory.appendChild(response);
                    messageHistory.scrollTop = messageHistory.scrollHeight;
                }, 2000);
            }
        });
        
        // Gestion du panier
        let cart = [];
        const cartContainer = document.getElementById('cart-container');
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const closeCartBtn = document.getElementById('close-cart');
        const checkoutBtn = document.getElementById('checkout');
        
        // Ajouter un plat au panier
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const platId = this.getAttribute('data-plat-id');
                const platNom = this.getAttribute('data-plat-nom');
                const platPrix = parseFloat(this.getAttribute('data-plat-prix'));
                
                // Vérifier si le plat est déjà dans le panier
                const existingItem = cart.find(item => item.id === platId);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id: platId,
                        nom: platNom,
                        prix: platPrix,
                        quantity: 1
                    });
                }
                
                updateCart();
                cartContainer.classList.add('active');
            });
        });
        
        // Mettre à jour l'affichage du panier
        function updateCart() {
            cartItems.innerHTML = '';
            let total = 0;
            
            cart.forEach(item => {
                const itemTotal = item.prix * item.quantity;
                total += itemTotal;
                
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="cart-item-info">
                        <div>${item.nom}</div>
                        <div>${item.prix.toFixed(2)} €</div>
                    </div>
                    <div class="cart-item-quantity">
                        <button class="decrease-quantity" data-id="${item.id}">-</button>
                        <span>${item.quantity}</span>
                        <button class="increase-quantity" data-id="${item.id}">+</button>
                    </div>
                    <div>${itemTotal.toFixed(2)} €</div>
                `;
                
                cartItems.appendChild(cartItem);
            });
            
            cartTotal.textContent = `Total: ${total.toFixed(2)} €`;
            
            // Ajouter les événements pour les boutons de quantité
            document.querySelectorAll('.increase-quantity').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-id');
                    const item = cart.find(item => item.id === itemId);
                    if (item) {
                        item.quantity += 1;
                        updateCart();
                    }
                });
            });
            
            document.querySelectorAll('.decrease-quantity').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-id');
                    const item = cart.find(item => item.id === itemId);
                    if (item) {
                        item.quantity -= 1;
                        if (item.quantity <= 0) {
                            cart = cart.filter(i => i.id !== itemId);
                        }
                        updateCart();
                    }
                });
            });
        }
        
        // Fermer le panier
        closeCartBtn.addEventListener('click', function() {
            cartContainer.classList.remove('active');
        });
        
        // Commander
        checkoutBtn.addEventListener('click', function() {
            if (cart.length === 0) {
                alert('Votre panier est vide.');
                return;
            }
            
            // Préparer les données de la commande
            const plats = cart.map(item => ({
                id: item.id,
                nom: item.nom,
                quantite: item.quantity,
                prix: item.prix
            }));
            
            const montantTotal = cart.reduce((total, item) => total + (item.prix * item.quantity), 0);
            
            // Envoyer la commande au serveur
            fetch('traiter_commande.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    plats: plats,
                    montantTotal: montantTotal
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Commande passée avec succès!');
                    cart = [];
                    updateCart();
                    cartContainer.classList.remove('active');
                    // Recharger la page pour afficher la nouvelle commande
                    location.reload();
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la commande.');
            });
        });
        
        // Annuler une réservation
        document.querySelectorAll('.annuler-reservation').forEach(button => {
            button.addEventListener('click', function() {
                const reservationId = this.getAttribute('data-id');
                
                if (confirm('Êtes-vous sûr de vouloir annuler cette réservation?')) {
                    fetch('annuler_reservation.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            reservationId: reservationId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Réservation annulée avec succès!');
                            location.reload();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Une erreur est survenue lors de l\'annulation.');
                    });
                }
            });
        });
    </script>
</body>
</html>