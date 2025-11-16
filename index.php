<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Gourmet Français - Restaurant Gastronomique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #d4af37;
            --secondary-color: #8b0000;
            --dark-color: #1a1a1a;
            --light-color: #f8f9fa;
            --accent-color: #ff6b6b;
        }
        
        body {
            font-family: 'Playfair Display', serif;
            color: #333;
            overflow-x: hidden;
        }
        
        .navbar {
            background-color: rgba(26, 26, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-family: 'Dancing Script', cursive;
            font-size: 28px;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8cmVzdGF1cmFudHxlbnwwfHwwfHw%3D&w=1000&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to top, var(--light-color), transparent);
        }
        
        .display-3 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .lead {
            font-size: 1.3rem;
            margin-bottom: 30px;
        }
        
        .btn-gold {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-gold:hover {
            background-color: transparent;
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .section-title {
            position: relative;
            margin-bottom: 50px;
            font-family: 'Playfair Display', serif;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .login-option {
            transition: transform 0.3s;
            height: 100%;
        }
        
        .login-option:hover {
            transform: translateY(-10px);
        }
        
        .menu-category {
            margin-bottom: 50px;
        }
        
        .menu-item {
            padding: 20px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s;
        }
        
        .menu-item:hover {
            background-color: #f9f9f9;
        }
        
        .menu-item-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--dark-color);
        }
        
        .menu-item-price {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .btn-order {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            transition: all 0.3s;
        }
        
        .btn-order:hover {
            background-color: var(--primary-color);
            transform: scale(1.05);
        }
        
        .reservation-section {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mzh8fHJlc3RhdXJhbnR8ZW58MHx8MHx8&auto=format&fit=crop&w=1000&q=60');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }
        
        .social-icon {
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            transition: all 0.3s;
        }
        
        .social-icon:hover {
            color: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            opacity: 0;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .back-to-top.show {
            opacity: 1;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fadeIn {
            animation: fadeIn 1s ease forwards;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                height: 80vh;
                text-align: center;
            }
            
            .display-3 {
                font-size: 2.5rem;
            }
            
            .lead {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-cup-hot-fill me-2"></i>Le Gourmet Français
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#reservation">Réservation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>Connexion
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="login_client.php"><i class="bi bi-person me-2"></i>Espace Client</a></li>
                            <li><a class="dropdown-item" href="login_admin.php"><i class="bi bi-shield-lock me-2"></i>Espace Admin</a></li>
                            <li><a class="dropdown-item" href="login_gerant.php"><i class="bi bi-gear me-2"></i>Espace Gérant</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 hero-content animate-fadeIn">
                    <h1 class="display-3 fw-bold">Le Gourmet Français</h1>
                    <p class="lead">Découvrez une expérience culinaire exceptionnelle au cœur de Paris. Notre chef étoilé vous invite à un voyage gastronomique à travers les saveurs authentiques de la cuisine française.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#reservation" class="btn btn-gold">Réserver une table</a>
                        <a href="#menu" class="btn btn-outline-light">Découvrir le menu</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5" style="background-color: var(--light-color);">
        <div class="container py-5">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="section-title display-5">À propos de nous</h2>
                    <p class="lead">Notre histoire et notre engagement</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NXx8cmVzdGF1cmFudCUyMGludGVyaW9yfGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=500&q=60" alt="Restaurant interior" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-4">Une tradition culinaire depuis 1985</h3>
                    <p class="mb-4">Le Gourmet Français vous accueille dans un cadre chaleureux et élégant pour vous faire découvrir les saveurs authentiques de la cuisine française. Notre restaurant allie tradition et modernité pour vous offrir une expérience gastronomique unique.</p>
                    <p class="mb-4">Nos chefs, formés aux meilleures techniques, revisitent les classiques avec créativité tout en respectant les produits de saison et les producteurs locaux. Chaque plat est une œuvre d'art qui ravit tous les sens.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#reservation" class="btn btn-gold">Réserver maintenant</a>
                        <a href="#contact" class="btn btn-outline-dark">Nous contacter</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-5">
        <div class="container py-5">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="section-title display-5">Notre Menu</h2>
                    <p class="lead">Découvrez nos délicieuses créations</p>
                </div>
            </div>
            
            <div class="row mb-5">
                <div class="col-12">
                    <ul class="nav nav-pills justify-content-center mb-4" id="menuTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="entrees-tab" data-bs-toggle="pill" data-bs-target="#entrees" type="button" role="tab">Entrées</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="plats-tab" data-bs-toggle="pill" data-bs-target="#plats" type="button" role="tab">Plats Principaux</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="desserts-tab" data-bs-toggle="pill" data-bs-target="#desserts" type="button" role="tab">Desserts</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="boissons-tab" data-bs-toggle="pill" data-bs-target="#boissons" type="button" role="tab">Boissons</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="menuTabsContent">
                        <!-- Entrées -->
                        <div class="tab-pane fade show active" id="entrees" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Tartare de Saumon</h5>
                                            <p class="mb-0">Saumon frais, avocat, citron vert et aneth</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">14,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Foie Gras Maison</h5>
                                            <p class="mb-0">Accompagné de confiture d'oignons et toast</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">18,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Salade César</h5>
                                            <p class="mb-0">Laitue romaine, croûtons, parmesan et sauce césar</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">12,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Soupe à l'Oignon</h5>
                                            <p class="mb-0">Soupe traditionnelle gratinée avec emmental</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">10,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Plats Principaux -->
                        <div class="tab-pane fade" id="plats" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Filet de Boeuf Rossini</h5>
                                            <p class="mb-0">Avec foie gras et sauce au vin rouge</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">32,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Coq au Vin</h5>
                                            <p class="mb-0">Recette traditionnelle au vin rouge</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">24,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Bouillabaisse Marseillaise</h5>
                                            <p class="mb-0">Soupe de poissons et fruits de mer</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">28,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Canard à l'Orange</h5>
                                            <p class="mb-0">Magret de canard avec sauce à l'orange</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">26,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Desserts -->
                        <div class="tab-pane fade" id="desserts" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Soufflé au Chocolat</h5>
                                            <p class="mb-0">Servi avec une boule de glace vanille</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">9,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Crème Brûlée</h5>
                                            <p class="mb-0">Vanille de Madagascar et caramel croquant</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">8,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Tarte Tatin</h5>
                                            <p class="mb-0">Tarte aux pommes caramélisées</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">10,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Profiteroles</h5>
                                            <p class="mb-0">Chou à la crème et sauce chocolat</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">11,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Boissons -->
                        <div class="tab-pane fade" id="boissons" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Vin Rouge Maison</h5>
                                            <p class="mb-0">Bordeaux AOC, verre</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">6,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Champagne</h5>
                                            <p class="mb-0">Brut Réserve, flute</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">12,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Cocktail Signature</h5>
                                            <p class="mb-0">"Le French Twist", gin, liqueur de violette, citron</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">14,50 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="menu-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="menu-item-title">Café Gourmand</h5>
                                            <p class="mb-0">Café espresso avec assortiment de mini desserts</p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="menu-item-price me-3">9,90 €</span>
                                            <button class="btn btn-order" data-bs-toggle="modal" data-bs-target="#loginModal">Commander</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#reservation" class="btn btn-gold btn-lg">Réserver une table</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="section-title display-5">Nos Services</h2>
                    <p class="lead">Tout pour votre expérience gastronomique</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="card h-100 border-0">
                        <div class="card-body">
                            <i class="bi bi-egg-fried feature-icon"></i>
                            <h4 class="card-title">Carte Variée</h4>
                            <p class="card-text">Découvrez notre menu varié avec des plats traditionnels et créatifs, préparés avec des ingrédients frais et locaux.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="card h-100 border-0">
                        <div class="card-body">
                            <i class="bi bi-calendar-event feature-icon"></i>
                            <h4 class="card-title">Événements Privés</h4>
                            <p class="card-text">Organisez vos événements privés dans notre espace dédié. Anniversaires, mariages, séminaires sur mesure.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="card h-100 border-0">
                        <div class="card-body">
                            <i class="bi bi-truck feature-icon"></i>
                            <h4 class="card-title">Service Traiteur</h4>
                            <p class="card-text">Profitez de notre service traiteur pour toutes vos occasions. Livraison et installation comprises.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reservation Section -->
    <section id="reservation" class="py-5 reservation-section">
        <div class="container py-5">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="section-title display-5 text-white">Réservation</h2>
                    <p class="lead text-white">Réservez votre table en ligne</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label text-white">Nom complet</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label text-white">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label text-white">Date</label>
                                <input type="date" class="form-control" id="date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="time" class="form-label text-white">Heure</label>
                                <input type="time" class="form-control" id="time" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="guests" class="form-label text-white">Nombre de personnes</label>
                                <select class="form-select" id="guests" required>
                                    <option value="1">1 personne</option>
                                    <option value="2" selected>2 personnes</option>
                                    <option value="3">3 personnes</option>
                                    <option value="4">4 personnes</option>
                                    <option value="5">5+ personnes</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label text-white">Téléphone</label>
                                <input type="tel" class="form-control" id="phone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label text-white">Demandes spéciales</label>
                            <textarea class="form-control" id="message" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold w-100">Réserver maintenant</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container py-5">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="section-title display-5">Contact</h2>
                    <p class="lead">Restons en contact</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <i class="bi bi-geo-alt feature-icon"></i>
                    <h4>Adresse</h4>
                    <p>123 Avenue de la Gastronomie<br>75008 Paris, France</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <i class="bi bi-telephone feature-icon"></i>
                    <h4>Téléphone</h4>
                    <p>+33 1 23 45 67 89</p>
                    <p>Réservations: +33 1 98 76 54 32</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <i class="bi bi-envelope feature-icon"></i>
                    <h4>Email</h4>
                    <p>contact@legourmetfrancais.fr</p>
                    <p>reservations@legourmetfrancais.fr</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-12">
                    <div class="map-container" style="height: 400px; border-radius: 15px; overflow: hidden;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.991625693759!2d2.292292615807365!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66fe7%2C0x0%3A0x8ddca9ee380ef7e0!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1643031064938!5m2!1sfr!2sfr" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-twitter"></i></a>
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

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Connexion requise</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Pour commander, veuillez vous connecter à votre compte.</p>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card login-option text-center p-4">
                                <i class="bi bi-person mb-3" style="font-size: 2rem;"></i>
                                <h5>Espace Client</h5>
                                <p>Accédez à votre compte pour commander</p>
                                <a href="login_client.php" class="btn btn-gold">Se connecter</a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card login-option text-center p-4">
                                <i class="bi bi-person-plus mb-3" style="font-size: 2rem;"></i>
                                <h5>Nouveau client</h5>
                                <p>Créez un compte pour commencer à commander</p>
                                <a href="register_client.php" class="btn btn-outline-dark">S'inscrire</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });
        
        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').style.padding = '10px 0';
                document.querySelector('.navbar').style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            } else {
                document.querySelector('.navbar').style.padding = '15px 0';
                document.querySelector('.navbar').style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>