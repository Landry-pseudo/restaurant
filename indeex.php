<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Délicieux Restaurant - Commandez en ligne</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #FFD700; /* Jaune */
            --secondary: #DC143C; /* Rouge */
            --accent: #4169E1; /* Bleu royal */
            --light: #FFFFFF; /* Blanc */
            --dark: #333333; /* Texte foncé */
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: var(--dark);
        }
        
        /* Header et Navigation */
        header {
            background: linear-gradient(to right, var(--secondary), var(--primary));
            padding: 1rem;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo h1 {
            color: var(--light);
            font-size: 1.8rem;
            margin-left: 10px;
        }
        
        .logo-icon {
            color: var(--light);
            font-size: 2rem;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 1.5rem;
        }
        
        nav ul li a {
            color: var(--light);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        nav ul li a:hover {
            color: var(--accent);
        }
        
        .auth-buttons button {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            margin-left: 10px;
            transition: all 0.3s ease;
        }
        
        .auth-buttons button:hover {
            background-color: var(--secondary);
        }
        
        /* Hero Section */
        .hero {
            background: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cmVzdGF1cmFudHxlbnwwfHwwfHx8MA%3D%3D&w=1000&q=80') no-repeat center center/cover;
            height: 500px;
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }
        
        .hero-content {
            position: relative;
            color: var(--light);
            text-align: center;
            width: 100%;
            padding: 0 1rem;
        }
        
        .hero-content h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-button {
            background-color: var(--secondary);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 4px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            background-color: var(--accent);
            transform: translateY(-3px);
        }
        
        /* Menu Section */
        .menu-section {
            padding: 4rem 0;
            background-color: var(--light);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--secondary);
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--primary);
        }
        
        .menu-categories {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        
        .category-btn {
            background-color: var(--light);
            border: 2px solid var(--primary);
            padding: 0.5rem 1.5rem;
            margin: 0 0.5rem 1rem;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .category-btn.active, .category-btn:hover {
            background-color: var(--primary);
            color: var(--light);
        }
        
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .menu-item {
            background-color: var(--light);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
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
            padding: 1.5rem;
        }
        
        .menu-item-title {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .menu-item h3 {
            color: var(--dark);
        }
        
        .menu-item-price {
            color: var(--secondary);
            font-weight: bold;
        }
        
        .menu-item-desc {
            color: #666;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .add-to-cart {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .add-to-cart:hover {
            background-color: var(--secondary);
        }
        
        /* Order Options */
        .order-options {
            padding: 4rem 0;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: var(--light);
            text-align: center;
        }
        
        .options-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .option-card {
            background-color: var(--light);
            color: var(--dark);
            border-radius: 8px;
            padding: 2rem;
            width: 300px;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }
        
        .option-card:hover {
            transform: translateY(-10px);
        }
        
        .option-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--accent);
        }
        
        .option-card h3 {
            margin-bottom: 1rem;
            color: var(--secondary);
        }
        
        .option-card p {
            margin-bottom: 1.5rem;
            color: #666;
        }
        
        .option-button {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .option-button:hover {
            background-color: var(--secondary);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: var(--light);
            padding: 3rem 0 1rem;
        }
        
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        
        .footer-section {
            flex: 1;
            min-width: 250px;
            margin-bottom: 2rem;
            padding: 0 1rem;
        }
        
        .footer-section h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: var(--secondary);
        }
        
        .footer-section p, .footer-section a {
            color: #ccc;
            margin-bottom: 0.5rem;
            display: block;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-section a:hover {
            color: var(--primary);
        }
        
        .social-icons a {
            display: inline-block;
            margin-right: 1rem;
            font-size: 1.5rem;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #444;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav ul li {
                margin: 0 0.5rem 0.5rem;
            }
            
            .auth-buttons {
                margin-top: 1rem;
            }
            
            .hero-content h2 {
                font-size: 2rem;
            }
            
            .menu-items {
                grid-template-columns: 1fr;
            }
            
            .options-container {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-utensils logo-icon"></i>
                    <h1>Délicieux Restaurant</h1>
                </div>
                
                <nav>
                    <ul>
                        <li><a href="#home">Accueil</a></li>
                        <li><a href="#menu">Menu</a></li>
                        <li><a href="#about">À Propos</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </nav>
                
                <div class="auth-buttons">
                    <button id="login-btn">Connexion</button>
                    <button id="register-btn">Inscription</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h2>Une expérience culinaire exceptionnelle</h2>
                <p>Découvrez nos délicieux plats préparés avec des ingrédients frais et de saison. Commandez en ligne pour une livraison rapide ou réservez une table.</p>
                <button class="cta-button">Voir le Menu</button>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu-section" id="menu">
        <div class="container">
            <h2 class="section-title">Notre Menu</h2>
            
            <div class="menu-categories">
                <button class="category-btn active">Tous</button>
                <button class="category-btn">Entrées</button>
                <button class="category-btn">Plats Principaux</button>
                <button class="category-btn">Desserts</button>
                <button class="category-btn">Boissons</button>
            </div>
            
            <div class="menu-items">
                <!-- Item 1 -->
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8cGl6emF8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60" alt="Pizza Margherita">
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3>Pizza Margherita</h3>
                            <span class="menu-item-price">12,99 €</span>
                        </div>
                        <p class="menu-item-desc">Sauce tomate, mozzarella, basilic frais sur une pâte maison.</p>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
                
                <!-- Item 2 -->
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGJ1cmdlcnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&w=500&q=60" alt="Burger Gourmet">
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3>Burger Gourmet</h3>
                            <span class="menu-item-price">14,50 €</span>
                        </div>
                        <p class="menu-item-desc">Steak haché 180g, cheddar, bacon, oignons caramélisés, sauce maison.</p>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
                
                <!-- Item 3 -->
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1619894991209-42e777c7b1f2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fHNhbGFkfGVufDB8fDB8fHww&auto=format&fit=crop&w=500&q=60" alt="Salade César">
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3>Salade César</h3>
                            <span class="menu-item-price">9,90 €</span>
                        </div>
                        <p class="menu-item-desc">Laitue romaine, croûtons, parmesan, sauce césar maison.</p>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
                
                <!-- Item 4 -->
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8cGFzdGF8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60" alt="Pâtes Carbonara">
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3>Pâtes Carbonara</h3>
                            <span class="menu-item-price">11,75 €</span>
                        </div>
                        <p class="menu-item-desc">Spaghetti, sauce carbonara crémeuse, pancetta, parmesan.</p>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
                
                <!-- Item 5 -->
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fGZvb2R8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60" alt="Saumon Grillée">
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3>Saumon Grillée</h3>
                            <span class="menu-item-price">16,90 €</span>
                        </div>
                        <p class="menu-item-desc">Filet de saumon, légumes de saison, riz basmati.</p>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
                
                <!-- Item 6 -->
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1559715745-e1b33a271c8f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGRlc3NlcnR8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60" alt="Fondant au Chocolat">
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3>Fondant au Chocolat</h3>
                            <span class="menu-item-price">6,50 €</span>
                        </div>
                        <p class="menu-item-desc">Gâteau au chocolat avec cœur coulant, glace vanille.</p>
                        <button class="add-to-cart">Ajouter au panier</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Options -->
    <section class="order-options" id="order">
        <div class="container">
            <h2 class="section-title">Comment commander</h2>
            
            <div class="options-container">
                <div class="option-card">
                    <i class="fas fa-truck option-icon"></i>
                    <h3>Livraison à domicile</h3>
                    <p>Commandez en ligne et faites-vous livrer où vous voulez en moins de 45 minutes.</p>
                    <button class="option-button">Commander</button>
                </div>
                
                <div class="option-card">
                    <i class="fas fa-store option-icon"></i>
                    <h3>À emporter</h3>
                    <p>Commandez en ligne et venez récupérer votre repas à l'heure qui vous convient.</p>
                    <button class="option-button">Commander</button>
                </div>
                
                <div class="option-card">
                    <i class="fas fa-utensils option-icon"></i>
                    <h3>Sur place</h3>
                    <p>Réservez une table et venez déguster nos plats dans notre restaurant.</p>
                    <button class="option-button">Réserver</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>À propos de nous</h3>
                    <p>Délicieux Restaurant propose une cuisine raffinée avec des ingrédients frais et locaux depuis 2010.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Rue du Restaurant, Paris</p>
                    <p><i class="fas fa-phone"></i> +33 1 23 45 67 89</p>
                    <p><i class="fas fa-envelope"></i> contact@delicieux-restaurant.fr</p>
                </div>
                
                <div class="footer-section">
                    <h3>Horaires</h3>
                    <p>Lundi-Vendredi: 11h-15h / 18h-23h</p>
                    <p>Samedi-Dimanche: 11h-23h</p>
                </div>
                
                <div class="footer-section">
                    <h3>Suivez-nous</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 Délicieux Restaurant. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Script pour la navigation et les interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des boutons de catégorie
            const categoryButtons = document.querySelectorAll('.category-btn');
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    // Ici, on filtrerait les éléments du menu en fonction de la catégorie
                });
            });
            
            // Simulation d'ajout au panier
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const itemName = this.parentElement.querySelector('h3').textContent;
                    alert(`${itemName} a été ajouté à votre panier!`);
                });
            });
            
            // Gestion des boutons de connexion/inscription
            document.getElementById('login-btn').addEventListener('click', function() {
                alert('Ouverture de la modale de connexion');
                // Ici, on ouvrirait une modale de connexion
            });
            
            document.getElementById('register-btn').addEventListener('click', function() {
                alert('Ouverture de la modale d\'inscription');
                // Ici, on ouvrirait une modale d'inscription
            });
            
            // Gestion des boutons de commande
            const orderButtons = document.querySelectorAll('.option-button');
            orderButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const option = this.parentElement.querySelector('h3').textContent;
                    alert(`Redirection vers la page de ${option}`);
                    // Ici, on redirigerait vers la page de commande appropriée
                });
            });
        });
    </script>
</body>
</html>