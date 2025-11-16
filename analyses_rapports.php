<?php
// analyses_rapports.php - Version améliorée avec intégration base de données
session_start();
require_once 'config.php';
verifier_connexion();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Déterminer la période
$period = isset($_GET['period']) ? $_GET['period'] : 'week';

// Récupérer les données selon la période
switch ($period) {
    case 'today':
        $date_condition = "DATE(date_commande) = CURDATE()";
        $group_by = "HOUR(date_commande)";
        $labels_format = "H:i";
        break;
    case 'month':
        $date_condition = "YEAR(date_commande) = YEAR(CURDATE()) AND MONTH(date_commande) = MONTH(CURDATE())";
        $group_by = "DAY(date_commande)";
        $labels_format = "d/m";
        break;
    case 'year':
        $date_condition = "YEAR(date_commande) = YEAR(CURDATE())";
        $group_by = "MONTH(date_commande)";
        $labels_format = "M";
        break;
    case 'week':
    default:
        $date_condition = "YEARWEEK(date_commande, 1) = YEARWEEK(CURDATE(), 1)";
        $group_by = "DAYOFWEEK(date_commande)";
        $labels_format = "D";
        break;
}

// Récupérer les données des ventes
$query = $pdo->prepare("SELECT 
    DATE(date_commande) as date, 
    COUNT(*) as nb_commandes, 
    SUM(montant_total) as chiffre_affaires,
    AVG(montant_total) as panier_moyen
    FROM commandes 
    WHERE $date_condition
    GROUP BY DATE(date_commande)
    ORDER BY date");
$query->execute();
$ventes_data = $query->fetchAll();

// Préparer les données pour le graphique
$dates = [];
$commandes = [];
$chiffre_affaires = [];
$panier_moyen = [];

foreach ($ventes_data as $data) {
    $dates[] = date('d/m', strtotime($data['date']));
    $commandes[] = (int)$data['nb_commandes'];
    $chiffre_affaires[] = (float)$data['chiffre_affaires'];
    $panier_moyen[] = (float)$data['panier_moyen'];
}

// Récupérer les plats les plus populaires
$query = $pdo->prepare("SELECT 
    p.nom, 
    COUNT(cp.plat_id) as nb_ventes,
    SUM(p.prix) as chiffre_affaires_plat
    FROM commandes_plats cp
    JOIN plats p ON cp.plat_id = p.id
    JOIN commandes c ON cp.commande_id = c.id
    WHERE $date_condition
    GROUP BY cp.plat_id
    ORDER BY nb_ventes DESC
    LIMIT 10");
$query->execute();
$plats_populaires = $query->fetchAll();

// Récupérer les ventes par catégorie
$query = $pdo->prepare("SELECT 
    cat.nom as categorie,
    COUNT(cp.plat_id) as nb_ventes,
    SUM(p.prix) as chiffre_affaires
    FROM commandes_plats cp
    JOIN plats p ON cp.plat_id = p.id
    JOIN categories cat ON p.categorie_id = cat.id
    JOIN commandes c ON cp.commande_id = c.id
    WHERE $date_condition
    GROUP BY cat.id
    ORDER BY nb_ventes DESC");
$query->execute();
$ventes_par_categorie = $query->fetchAll();

// Récupérer les statistiques de performance
$query = $pdo->query("SELECT 
    COUNT(DISTINCT c.id) as nb_commandes,
    COUNT(DISTINCT e.id) as nb_employes,
    AVG(TIMESTAMPDIFF(MINUTE, c.date_commande, c.date_servi)) as temps_moyen
    FROM commandes c
    LEFT JOIN employes e ON c.employe_id = e.id
    WHERE $date_condition AND c.statut = 'servie'");
$performance_data = $query->fetch();

// Récupérer les données pour l'analyse des coûts
$query = $pdo->query("SELECT 
    SUM(montant_total) as chiffre_affaires_total,
    (SELECT SUM(cout * quantite_utilisee) FROM recettes_ingredients ri 
     JOIN plats p ON ri.plat_id = p.id 
     JOIN commandes_plats cp ON p.id = cp.plat_id
     JOIN commandes c ON cp.commande_id = c.id
     WHERE $date_condition) as cout_ingredients
    FROM commandes
    WHERE $date_condition");
$couts_data = $query->fetch();

// Calculer la marge
$marge_brute = $couts_data['chiffre_affaires_total'] - $couts_data['cout_ingredients'];
$taux_marge = $couts_data['chiffre_affaires_total'] > 0 ? ($marge_brute / $couts_data['chiffre_affaires_total']) * 100 : 0;

// Récupérer les données pour les tendances annuelles
$query = $pdo->query("SELECT 
    YEAR(date_commande) as annee,
    MONTH(date_commande) as mois,
    SUM(montant_total) as chiffre_affaires
    FROM commandes
    WHERE YEAR(date_commande) >= YEAR(CURDATE()) - 1
    GROUP BY YEAR(date_commande), MONTH(date_commande)
    ORDER BY annee, mois");
$tendances_data = $query->fetchAll();

// Préparer les données pour le graphique des tendances
$tendances_annee_courante = [];
$tendances_annee_precedente = [];
$mois_labels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];

// Initialiser les tableaux
for ($i = 1; $i <= 12; $i++) {
    $tendances_annee_courante[$i] = 0;
    $tendances_annee_precedente[$i] = 0;
}

// Remplir les tableaux avec les données
foreach ($tendances_data as $data) {
    if ($data['annee'] == date('Y')) {
        $tendances_annee_courante[(int)$data['mois']] = (float)$data['chiffre_affaires'];
    } else if ($data['annee'] == date('Y') - 1) {
        $tendances_annee_precedente[(int)$data['mois']] = (float)$data['chiffre_affaires'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyse des Rapports - Le Gourmet Français</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 0;
            width: 260px;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: 1rem;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            margin: 0.15rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.15);
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar .nav-link i {
            width: 24px;
            height: 24px;
            margin-right: 12px;
            transition: all 0.3s;
        }
        
        .sidebar-heading {
            font-size: .75rem;
            text-transform: uppercase;
            padding: 0.5rem 1.5rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s;
        }
        
        .stat-card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: none;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        .stat-card .card-body {
            padding: 1.5rem;
        }
        
        .stat-card .card-title {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
            color: #6c757d;
        }
        
        .stat-card .card-text {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }
        
        .stat-card i {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }
        
        .table th {
            font-weight: 600;
            color: #495057;
            border-top: none;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
            border-radius: 6px;
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-bottom: none;
            border-radius: 4px 4px 0 0;
            margin-right: 5px;
        }
        
        .tab.active {
            background-color: white;
            border-bottom: 1px solid white;
            margin-bottom: -1px;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .positive {
            color: var(--success-color);
        }
        
        .negative {
            color: var(--danger-color);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                text-align: center;
            }
            
            .sidebar .nav-link span {
                display: none;
            }
            
            .sidebar .nav-link i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .sidebar-heading {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .tabs {
                flex-wrap: wrap;
            }
            
            .tab {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-sticky pt-3">
            <div class="text-center mb-4 px-3">
                <h4 class="text-white mb-1">Le Gourmet Français</h4>
                <p class="text-light small mb-2">Administration</p>
                <div class="bg-dark bg-opacity-25 rounded p-2 mt-2">
                    <p class="text-info small mb-0">Connecté: <?= $_SESSION['admin_nom'] ?></p>
                </div>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard_admin.php">
                        <i class="bi bi-speedometer2"></i>
                        <span>Tableau de bord</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gestion_menu.php">
                        <i class="bi bi-menu-button"></i>
                        <span>Gestion du Menu</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gestion_personnel.php">
                        <i class="bi bi-people"></i>
                        <span>Gestion du Personnel</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="suivis_commande.php">
                        <i class="bi bi-list-check"></i>
                        <span>Suivi des Commandes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="analyses_rapports.php">
                        <i class="bi bi-graph-up"></i>
                        <span>Analyses et Rapports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gestion_stock.php">
                        <i class="bi bi-box-seam"></i>
                        <span>Gestion des Stocks</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="configuration.php">
                        <i class="bi bi-gear"></i>
                        <span>Configuration</span>
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Déconnexion</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
            <h1 class="h2 mb-0">Analyses et Rapports</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <div class="btn-group me-2">
                    <a href="?period=today" class="btn btn-sm <?= $period == 'today' ? 'btn-primary' : 'btn-outline-secondary' ?>">Aujourd'hui</a>
                    <a href="?period=week" class="btn btn-sm <?= $period == 'week' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semaine</a>
                    <a href="?period=month" class="btn btn-sm <?= $period == 'month' ? 'btn-primary' : 'btn-outline-secondary' ?>">Mois</a>
                    <a href="?period=year" class="btn btn-sm <?= $period == 'year' ? 'btn-primary' : 'btn-outline-secondary' ?>">Année</a>
                </div>
                <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimer
                </button>
            </div>
        </div>

        <div class="tabs">
            <div class="tab active" data-tab="overview">Vue d'ensemble</div>
            <div class="tab" data-tab="sales">Ventes</div>
            <div class="tab" data-tab="dishes">Plats</div>
            <div class="tab" data-tab="performance">Performance</div>
        </div>

        <div class="tab-content active" id="overview">
            <!-- Cartes de statistiques -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 bg-white stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted">Chiffre d'Affaires</h6>
                                    <h3 class="card-text text-dark"><?= number_format(array_sum($chiffre_affaires), 2) ?> €</h3>
                                </div>
                                <div class="text-success">
                                    <i class="bi bi-currency-euro"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> Données de la période
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 bg-white stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted">Commandes</h6>
                                    <h3 class="card-text text-dark"><?= array_sum($commandes) ?></h3>
                                </div>
                                <div class="text-primary">
                                    <i class="bi bi-cart3"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> Données de la période
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 bg-white stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted">Panier Moyen</h6>
                                    <h3 class="card-text text-dark"><?= count($panier_moyen) > 0 ? number_format(array_sum($panier_moyen) / count($panier_moyen), 2) : '0.00' ?> €</h3>
                                </div>
                                <div class="text-info">
                                    <i class="bi bi-basket"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> Données de la période
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 bg-white stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted">Marge Brute</h6>
                                    <h3 class="card-text text-dark"><?= number_format($taux_marge, 2) ?> %</h3>
                                </div>
                                <div class="text-warning">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> Données de la période
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Évolution des Ventes</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Plats Populaires</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <?php foreach ($plats_populaires as $index => $plat): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="fw-medium"><?= $index + 1 ?>. <?= htmlspecialchars($plat['nom']) ?></span>
                                    <span class="badge bg-primary rounded-pill"><?= $plat['nb_ventes'] ?> ventes</span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-content" id="sales">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Ventes par Catégorie</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="salesCategoryChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Statistiques des Ventes</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= number_format(array_sum($chiffre_affaires) / max(1, count($dates)), 2) ?> €</h4>
                                        <small class="text-muted">Moyenne/jour</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= count($commandes) > 0 ? number_format(array_sum($chiffre_affaires) / array_sum($commandes), 2) : '0.00' ?> €</h4>
                                        <small class="text-muted">Panier moyen</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= array_sum($commandes) ?></h4>
                                        <small class="text-muted">Total commandes</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= count($dates) > 0 ? round(array_sum($commandes) / count($dates), 1) : '0' ?></h4>
                                        <small class="text-muted">Cmd/jour en moy.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Tendances des Ventes</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-content" id="dishes">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Top 10 des Plats les Plus Vendus</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="dishesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Performance des Plats</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= count($plats_populaires) ?></h4>
                                        <small class="text-muted">Plats analysés</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= array_sum(array_column($plats_populaires, 'nb_ventes')) ?></h4>
                                        <small class="text-muted">Ventes totales</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= count($plats_populaires) > 0 ? number_format(array_sum(array_column($plats_populaires, 'chiffre_affaires_plat')) / array_sum(array_column($plats_populaires, 'nb_ventes')), 2) : '0.00' ?> €</h4>
                                        <small class="text-muted">Prix moyen</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= count($plats_populaires) > 0 ? number_format(array_sum(array_column($plats_populaires, 'chiffre_affaires_plat')), 2) : '0.00' ?> €</h4>
                                        <small class="text-muted">Chiffre d'affaires</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-content" id="performance">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Indicateurs de Performance</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="kpiChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Rentabilité</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= number_format($taux_marge, 1) ?>%</h4>
                                        <small class="text-muted">Marge brute</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= number_format($marge_brute, 2) ?> €</h4>
                                        <small class="text-muted">Marge totale</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= number_format($performance_data['temps_moyen'] ?? 0, 1) ?> min</h4>
                                        <small class="text-muted">Temps moyen de service</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 bg-light rounded">
                                        <h4 class="text-primary"><?= $performance_data['nb_employes'] ?? 0 ?></h4>
                                        <small class="text-muted">Employés actifs</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Analyse des Coûts</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="costsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des onglets
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabId = tab.getAttribute('data-tab');
                    
                    // Désactiver tous les onglets et contenus
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    // Activer l'onglet et le contenu correspondant
                    tab.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Graphique des ventes
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($dates) ?>,
                    datasets: [{
                        label: 'Chiffre d\'affaires (€)',
                        data: <?= json_encode($chiffre_affaires) ?>,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        tension: 0.3,
                        fill: true,
                        yAxisID: 'y'
                    }, {
                        label: 'Nombre de commandes',
                        data: <?= json_encode($commandes) ?>,
                        borderColor: '#e74c3c',
                        backgroundColor: 'rgba(231, 76, 60, 0.1)',
                        tension: 0.3,
                        fill: true,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Chiffre d\'affaires (€)'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false
                            },
                            title: {
                                display: true,
                                text: 'Nombre de commandes'
                            }
                        }
                    }
                }
            });
            
            // Graphique des ventes par catégorie
            const salesCategoryCtx = document.getElementById('salesCategoryChart').getContext('2d');
            const salesCategoryChart = new Chart(salesCategoryCtx, {
                type: 'doughnut',
                data: {
                    labels: <?= json_encode(array_column($ventes_par_categorie, 'categorie')) ?>,
                    datasets: [{
                        data: <?= json_encode(array_column($ventes_par_categorie, 'chiffre_affaires')) ?>,
                        backgroundColor: [
                            '#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', 
                            '#1abc9c', '#34495e', '#f1c40f', '#d35400', '#7f8c8d'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        }
                    }
                }
            });

            // Graphique des tendances des ventes
            const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
            const salesTrendChart = new Chart(salesTrendCtx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($mois_labels) ?>,
                    datasets: [{
                        label: 'Année en cours',
                        data: <?= json_encode(array_values($tendances_annee_courante)) ?>,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        tension: 0.3,
                        fill: true
                    }, {
                        label: 'Année précédente',
                        data: <?= json_encode(array_values($tendances_annee_precedente)) ?>,
                        borderColor: '#95a5a6',
                        backgroundColor: 'rgba(149, 165, 166, 0.1)',
                        tension: 0.3,
                        fill: true,
                        borderDash: [5, 5]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Chiffre d\'affaires (€)'
                            }
                        }
                    }
                }
            });

            // Graphique des plats populaires
            const dishesCtx = document.getElementById('dishesChart').getContext('2d');
            const dishesChart = new Chart(dishesCtx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode(array_slice(array_column($plats_populaires, 'nom'), 0, 10)) ?>,
                    datasets: [{
                        label: 'Nombre de ventes',
                        data: <?= json_encode(array_slice(array_column($plats_populaires, 'nb_ventes'), 0, 10)) ?>,
                        backgroundColor: '#3498db',
                        borderColor: '#2980b9',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Nombre de ventes'
                            }
                        }
                    }
                }
            });

            // Graphique des indicateurs de performance
            const kpiCtx = document.getElementById('kpiChart').getContext('2d');
            const kpiChart = new Chart(kpiCtx, {
                type: 'radar',
                data: {
                    labels: ['Commandes', 'Chiffre d\'affaires', 'Panier moyen', 'Marge brute', 'Efficacité'],
                    datasets: [{
                        label: 'Performance',
                        data: [
                            <?= array_sum($commandes) / max(10, array_sum($commandes)) * 100 ?>,
                            <?= array_sum($chiffre_affaires) / max(1000, array_sum($chiffre_affaires)) * 100 ?>,
                            <?= (count($panier_moyen) > 0 ? array_sum($panier_moyen) / count($panier_moyen) : 0) / 50 * 100 ?>,
                            <?= $taux_marge ?>,
                            <?= 100 - (($performance_data['temps_moyen'] ?? 30) / 60 * 100) ?>
                        ],
                        backgroundColor: 'rgba(52, 152, 219, 0.2)',
                        borderColor: '#3498db',
                        pointBackgroundColor: '#3498db',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#3498db'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            angleLines: {
                                display: true
                            },
                            suggestedMin: 0,
                            suggestedMax: 100
                        }
                    }
                }
            });

            // Graphique des coûts
            const costsCtx = document.getElementById('costsChart').getContext('2d');
            const costsChart = new Chart(costsCtx, {
                type: 'bar',
                data: {
                    labels: ['Revenus', 'Coûts', 'Marge'],
                    datasets: [{
                        label: 'Montant (€)',
                        data: [
                            <?= $couts_data['chiffre_affaires_total'] ?? 0 ?>,
                            <?= $couts_data['cout_ingredients'] ?? 0 ?>,
                            <?= $marge_brute ?>
                        ],
                        backgroundColor: [
                            'rgba(46, 204, 113, 0.7)',
                            'rgba(231, 76, 60, 0.7)',
                            'rgba(52, 152, 219, 0.7)'
                        ],
                        borderColor: [
                            'rgb(46, 204, 113)',
                            'rgb(231, 76, 60)',
                            'rgb(52, 152, 219)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Montant (€)'
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>