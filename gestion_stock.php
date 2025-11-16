<?php
// gestion_stock.php - Version améliorée
session_start();
require_once 'config.php';
verifier_connexion();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'ajouter_produit':
                $ingredient = $_POST['ingredient'] ?? '';
                $categorie = $_POST['categorie'] ?? '';
                $quantite = $_POST['quantite'] ?? 0;
                $seuil_alerte = $_POST['seuil_alerte'] ?? 0;
                $unite_mesure = $_POST['unite_mesure'] ?? '';
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO stocks (ingredient, categorie, quantite, seuil_alerte, unite_mesure) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$ingredient, $categorie, $quantite, $seuil_alerte, $unite_mesure]);
                    
                    echo json_encode(['success' => true, 'message' => 'Produit ajouté avec succès']);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
                }
                exit;
                
            case 'modifier_produit':
                $id = $_POST['id'] ?? 0;
                $ingredient = $_POST['ingredient'] ?? '';
                $categorie = $_POST['categorie'] ?? '';
                $quantite = $_POST['quantite'] ?? 0;
                $seuil_alerte = $_POST['seuil_alerte'] ?? 0;
                $unite_mesure = $_POST['unite_mesure'] ?? '';
                
                try {
                    $stmt = $pdo->prepare("UPDATE stocks SET ingredient = ?, categorie = ?, quantite = ?, seuil_alerte = ?, unite_mesure = ? WHERE id = ?");
                    $stmt->execute([$ingredient, $categorie, $quantite, $seuil_alerte, $unite_mesure, $id]);
                    
                    echo json_encode(['success' => true, 'message' => 'Produit modifié avec succès']);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
                }
                exit;
                
            case 'commander_produit':
                $id = $_POST['id'] ?? 0;
                $quantite_commande = $_POST['quantite_commande'] ?? 0;
                
                try {
                    // Récupérer les informations du produit
                    $stmt = $pdo->prepare("SELECT * FROM stocks WHERE id = ?");
                    $stmt->execute([$id]);
                    $produit = $stmt->fetch();
                    
                    if ($produit) {
                        // Ajouter une commande (vous devrez créer la table commandes_fournisseurs si elle n'existe pas)
                        $stmt = $pdo->prepare("INSERT INTO commandes_fournisseurs (produit_id, quantite, statut, date_commande) VALUES (?, ?, 'en_attente', NOW())");
                        $stmt->execute([$id, $quantite_commande]);
                        
                        echo json_encode(['success' => true, 'message' => 'Commande passée avec succès']);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
                    }
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
                }
                exit;
        }
    }
}

// Initialisation des variables avec des valeurs par défaut
$stocks = [];
$alertes_count = 0;
$produits_count = 0;
$valeur_totale = 0;
$commandes_fournisseurs = [];

try {
    // Récupération des données de stock depuis la base de données
    $requete = $pdo->query("SELECT * FROM stocks ORDER BY quantite ASC");
    $stocks = $requete->fetchAll();

    // Compter les alertes de stock
    $requete = $pdo->query("SELECT COUNT(*) as total FROM stocks WHERE quantite <= seuil_alerte");
    $alertes_count = $requete->fetch()['total'] ?? 0;

    // Compter le nombre total de produits
    $requete = $pdo->query("SELECT COUNT(*) as total FROM stocks");
    $produits_count = $requete->fetch()['total'] ?? 0;

    // Récupérer les commandes en cours (table peut ne pas exister, donc gestion d'erreur)
    try {
        $requete = $pdo->query("SELECT * FROM commandes_fournisseurs WHERE statut = 'en_attente' OR statut = 'expediee' ORDER BY date_commande DESC LIMIT 3");
        $commandes_fournisseurs = $requete->fetchAll();
    } catch (PDOException $e) {
        // Si la table n'existe pas, on initialise un tableau vide
        $commandes_fournisseurs = [];
    }
} catch (PDOException $e) {
    // Gestion des erreurs de base de données
    $erreur_bdd = "Erreur de base de données : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks - Le Gourmet Français</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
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
        
        .alert-low {
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-medium {
            border-left: 4px solid var(--warning-color);
        }
        
        .stock-ok {
            border-left: 4px solid var(--success-color);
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
        
        .low-stock {
            background-color: #ffebee;
        }
        
        .progress {
            height: 10px;
            margin-bottom: 10px;
        }
        
        .page-title {
            color: var(--primary-color);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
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
                    <a class="nav-link" href="analyses_rapports.php">
                        <i class="bi bi-graph-up"></i>
                        <span>Analyses et Rapports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="gestion_stock.php">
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
            <h1 class="h2 mb-0">
                <i class="bi bi-box-seam me-2"></i>Gestion des Stocks
            </h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#modalAjoutProduit">
                    <i class="bi bi-plus-circle me-1"></i> Nouveau produit
                </button>
                <button class="btn btn-sm btn-outline-secondary" id="btnExportPDF">
                    <i class="bi bi-download me-1"></i> Exporter
                </button>
            </div>
        </div>

        <!-- Affichage des erreurs de base de données -->
        <?php if (isset($erreur_bdd)): ?>
        <div class="alert alert-danger mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= $erreur_bdd ?>
        </div>
        <?php endif; ?>

        <!-- Alertes de stock -->
        <?php if ($alertes_count > 0): ?>
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fa-lg"></i>
            <div>
                <strong><?= $alertes_count ?> produits</strong> nécessitent une réapprovisionnement urgent
            </div>
        </div>
        <?php endif; ?>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">Produits en stock</h6>
                                <h3 class="card-text text-dark"><?= $produits_count ?></h3>
                            </div>
                            <div class="text-primary">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">Alertes de stock</h6>
                                <h3 class="card-text text-dark"><?= $alertes_count ?></h3>
                            </div>
                            <div class="text-danger">
                                <i class="bi bi-exclamation-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">Valeur totale</h6>
                                <h3 class="card-text text-dark">N/A</h3>
                            </div>
                            <div class="text-success">
                                <i class="bi bi-currency-euro"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">Commandes en cours</h6>
                                <h3 class="card-text text-dark"><?= count($commandes_fournisseurs) ?></h3>
                            </div>
                            <div class="text-warning">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres et actions -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInput" placeholder="Rechercher un produit...">
                            <button class="btn btn-primary" type="button" id="searchButton">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#modalAjoutProduit">
                            <i class="bi bi-plus me-1"></i> Nouveau produit
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="bi bi-funnel me-1"></i> Filtres
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des stocks -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">État des stocks</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tableStocks">
                        <thead class="table-light">
                            <tr>
                                <th>Ingrédient</th>
                                <th>Catégorie</th>
                                <th>Stock actuel</th>
                                <th>Seuil d'alerte</th>
                                <th>Unité</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($stocks) > 0): ?>
                                <?php foreach ($stocks as $stock): 
                                    $pourcentage = ($stock['quantite'] / ($stock['seuil_alerte'] * 2)) * 100;
                                    $pourcentage = min(100, max(0, $pourcentage));
                                    
                                    if ($stock['quantite'] <= $stock['seuil_alerte']) {
                                        $badge_class = 'danger';
                                        $progress_class = 'danger';
                                        $row_class = 'low-stock';
                                    } elseif ($stock['quantite'] <= $stock['seuil_alerte'] * 1.5) {
                                        $badge_class = 'warning';
                                        $progress_class = 'warning';
                                        $row_class = '';
                                    } else {
                                        $badge_class = 'success';
                                        $progress_class = 'success';
                                        $row_class = '';
                                    }
                                ?>
                                <tr class="<?= $row_class ?>" data-id="<?= $stock['id'] ?>">
                                    <td>
                                        <?php 
                                        $icon = 'bi-question-circle';
                                        if (stripos($stock['ingredient'], 'carotte') !== false) $icon = 'bi-carrot';
                                        elseif (stripos($stock['ingredient'], 'poulet') !== false || stripos($stock['ingredient'], 'viande') !== false) $icon = 'bi-droplet';
                                        elseif (stripos($stock['ingredient'], 'poisson') !== false || stripos($stock['ingredient'], 'saumon') !== false) $icon = 'bi-droplet';
                                        elseif (stripos($stock['ingredient'], 'fromage') !== false) $icon = 'bi-circle';
                                        elseif (stripos($stock['ingredient'], 'vin') !== false) $icon = 'bi-cup-straw';
                                        ?>
                                        <i class="bi <?= $icon ?> text-<?= $badge_class ?> me-2"></i>
                                        <?= htmlspecialchars($stock['ingredient']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($stock['categorie'] ?? 'Non classé') ?></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-<?= $progress_class ?>" style="width: <?= $pourcentage ?>%"></div>
                                        </div>
                                        <span class="text-<?= $badge_class ?>"><?= $stock['quantite'] ?> <?= $stock['unite_mesure'] ?></span>
                                    </td>
                                    <td><?= $stock['seuil_alerte'] ?> <?= $stock['unite_mesure'] ?></td>
                                    <td><?= $stock['unite_mesure'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $badge_class ?>">
                                            <?php 
                                            if ($stock['quantite'] <= $stock['seuil_alerte']) echo 'Stock bas';
                                            elseif ($stock['quantite'] <= $stock['seuil_alerte'] * 1.5) echo 'Moyen';
                                            else echo 'Bon';
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1 btn-edit" data-id="<?= $stock['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalModifierProduit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success btn-commander" data-id="<?= $stock['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalCommanderProduit">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                                        <p class="text-muted">Aucun produit en stock</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Précédent</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Suivant</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Section réapprovisionnement -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card alert-low">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-danger">
                            <i class="bi bi-exclamation-circle me-2"></i>Produits à réapprovisionner
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php 
                            $produits_alerte = array_filter($stocks, function($stock) {
                                return $stock['quantite'] <= $stock['seuil_alerte'];
                            });
                            
                            if (count($produits_alerte) > 0):
                                foreach ($produits_alerte as $produit): 
                            ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-box text-danger me-2"></i>
                                    <?= htmlspecialchars($produit['ingredient']) ?>
                                    <span class="badge bg-danger ms-2"><?= $produit['quantite'] ?> <?= $produit['unite_mesure'] ?> restants</span>
                                </div>
                                <button class="btn btn-sm btn-outline-success btn-commander" data-id="<?= $produit['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalCommanderProduit">
                                    Commander <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </li>
                            <?php 
                                endforeach;
                            else:
                            ?>
                            <li class="list-group-item text-center text-muted">
                                Aucun produit nécessite de réapprovisionnement urgent
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="bi bi-truck me-2"></i>Commandes en cours
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php 
                            if (count($commandes_fournisseurs) > 0):
                                foreach ($commandes_fournisseurs as $commande): 
                                    $badge_class = [
                                        'en_attente' => 'warning',
                                        'expediee' => 'info',
                                        'livree' => 'success',
                                        'annulee' => 'danger'
                                    ][$commande['statut']] ?? 'secondary';
                            ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-box me-2 text-primary"></i>
                                    #CMD-<?= str_pad($commande['id'], 4, '0', STR_PAD_LEFT) ?> - <?= htmlspecialchars($commande['fournisseur'] ?? 'Inconnu') ?>
                                    <span class="badge bg-<?= $badge_class ?> ms-2"><?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?></span>
                                </div>
                                <small><?= date('d/m/Y', strtotime($commande['date_commande'])) ?></small>
                            </li>
                            <?php 
                                endforeach;
                            else:
                            ?>
                            <li class="list-group-item text-center text-muted">
                                Aucune commande fournisseur en cours
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajout Produit -->
    <div class="modal fade" id="modalAjoutProduit" tabindex="-1" aria-labelledby="modalAjoutProduitLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAjoutProduitLabel">Ajouter un nouveau produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formAjoutProduit">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="ingredient" class="form-label">Nom de l'ingrédient</label>
                            <input type="text" class="form-control" id="ingredient" name="ingredient" required>
                        </div>
                        <div class="mb-3">
                            <label for="categorie" class="form-label">Catégorie</label>
                            <select class="form-select" id="categorie" name="categorie" required>
                                <option value="">Sélectionner une catégorie</option>
                                <option value="Légumes">Légumes</option>
                                <option value="Viandes">Viandes</option>
                                <option value="Poissons">Poissons</option>
                                <option value="Produits laitiers">Produits laitiers</option>
                                <option value="Épices">Épices</option>
                                <option value="Boissons">Boissons</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantité</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="seuil_alerte" class="form-label">Seuil d'alerte</label>
                            <input type="number" class="form-control" id="seuil_alerte" name="seuil_alerte" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="unite_mesure" class="form-label">Unité de mesure</label>
                            <select class="form-select" id="unite_mesure" name="unite_mesure" required>
                                <option value="">Sélectionner une unité</option>
                                <option value="kg">kg</option>
                                <option value="g">g</option>
                                <option value="L">L</option>
                                <option value="mL">mL</option>
                                <option value="pièce">pièce</option>
                                <option value="unité">unité</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Modifier Produit -->
    <div class="modal fade" id="modalModifierProduit" tabindex="-1" aria-labelledby="modalModifierProduitLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalModifierProduitLabel">Modifier le produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formModifierProduit">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_ingredient" class="form-label">Nom de l'ingrédient</label>
                            <input type="text" class="form-control" id="edit_ingredient" name="ingredient" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_categorie" class="form-label">Catégorie</label>
                            <select class="form-select" id="edit_categorie" name="categorie" required>
                                <option value="">Sélectionner une catégorie</option>
                                <option value="Légumes">Légumes</option>
                                <option value="Viandes">Viandes</option>
                                <option value="Poissons">Poissons</option>
                                <option value="Produits laitiers">Produits laitiers</option>
                                <option value="Épices">Épices</option>
                                <option value="Boissons">Boissons</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_quantite" class="form-label">Quantité</label>
                            <input type="number" class="form-control" id="edit_quantite" name="quantite" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_seuil_alerte" class="form-label">Seuil d'alerte</label>
                            <input type="number" class="form-control" id="edit_seuil_alerte" name="seuil_alerte" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_unite_mesure" class="form-label">Unité de mesure</label>
                            <select class="form-select" id="edit_unite_mesure" name="unite_mesure" required>
                                <option value="">Sélectionner une unité</option>
                                <option value="kg">kg</option>
                                <option value="g">g</option>
                                <option value="L">L</option>
                                <option value="mL">mL</option>
                                <option value="pièce">pièce</option>
                                <option value="unité">unité</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Commander Produit -->
    <div class="modal fade" id="modalCommanderProduit" tabindex="-1" aria-labelledby="modalCommanderProduitLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCommanderProduitLabel">Commander un produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formCommanderProduit">
                    <input type="hidden" id="commande_id" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="produit_nom" class="form-label">Produit</label>
                            <input type="text" class="form-control" id="produit_nom" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="stock_actuel" class="form-label">Stock actuel</label>
                            <input type="text" class="form-control" id="stock_actuel" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="quantite_commande" class="form-label">Quantité à commander</label>
                            <input type="number" class="form-control" id="quantite_commande" name="quantite_commande" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Passer la commande</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialisation de jsPDF
        const { jsPDF } = window.jspdf;

        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de l'ajout de produit
            document.getElementById('formAjoutProduit').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append('action', 'ajouter_produit');
                
                fetch('gestion_stock.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue');
                });
            });
            
            // Gestion de la modification de produit
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const row = document.querySelector(`tr[data-id="${id}"]`);
                    
                    document.getElementById('edit_id').value = id;
                    document.getElementById('edit_ingredient').value = row.cells[0].textContent.trim();
                    document.getElementById('edit_categorie').value = row.cells[1].textContent.trim();
                    
                    // Extraire la quantité numérique
                    const quantiteText = row.cells[2].querySelector('span').textContent;
                    const quantite = parseFloat(quantiteText.split(' ')[0]);
                    document.getElementById('edit_quantite').value = quantite;
                    
                    // Extraire le seuil d'alerte
                    const seuilText = row.cells[3].textContent;
                    const seuil = parseFloat(seuilText.split(' ')[0]);
                    document.getElementById('edit_seuil_alerte').value = seuil;
                    
                    document.getElementById('edit_unite_mesure').value = row.cells[4].textContent.trim();
                });
            });
            
            document.getElementById('formModifierProduit').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append('action', 'modifier_produit');
                
                fetch('gestion_stock.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue');
                });
            });
            
            // Gestion de la commande de produit
            document.querySelectorAll('.btn-commander').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const row = document.querySelector(`tr[data-id="${id}"]`);
                    
                    document.getElementById('commande_id').value = id;
                    document.getElementById('produit_nom').value = row.cells[0].textContent.trim();
                    
                    // Extraire la quantité numérique
                    const quantiteText = row.cells[2].querySelector('span').textContent;
                    const quantite = parseFloat(quantiteText.split(' ')[0]);
                    document.getElementById('stock_actuel').value = quantiteText;
                });
            });
            
            document.getElementById('formCommanderProduit').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append('action', 'commander_produit');
                
                fetch('gestion_stock.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue');
                });
            });
            
            // Export PDF
            document.getElementById('btnExportPDF').addEventListener('click', function() {
                const doc = new jsPDF();
                
                // Titre
                doc.setFontSize(20);
                doc.text('État des Stocks - Le Gourmet Français', 14, 22);
                
                // Date
                doc.setFontSize(12);
                doc.text('Date: ' + new Date().toLocaleDateString(), 14, 30);
                
                // Tableau
                const table = document.getElementById('tableStocks');
                const data = [];
                
                // En-têtes
                const headers = [];
                for (let i = 0; i < table.rows[0].cells.length - 1; i++) { // -1 pour exclure la colonne Actions
                    headers.push(table.rows[0].cells[i].textContent.trim());
                }
                
                // Données
                for (let i = 1; i < table.rows.length; i++) {
                    const row = [];
                    for (let j = 0; j < table.rows[i].cells.length - 1; j++) { // -1 pour exclure la colonne Actions
                        row.push(table.rows[i].cells[j].textContent.trim());
                    }
                    data.push(row);
                }
                
                // Générer le tableau
                doc.autoTable({
                    head: [headers],
                    body: data,
                    startY: 40,
                    styles: { fontSize: 10 },
                    headStyles: { fillColor: [44, 62, 80] }
                });
                
                // Sauvegarder le PDF
                doc.save('etat_stocks_' + new Date().toISOString().slice(0, 10) + '.pdf');
            });
            
            // Recherche
            document.getElementById('searchButton').addEventListener('click', function() {
                const searchText = document.getElementById('searchInput').value.toLowerCase();
                const rows = document.querySelectorAll('#tableStocks tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchText)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            
            // Simulation de notifications d'alerte
            const alertesCount = <?= $alertes_count ?>;
            if (alertesCount > 0) {
                // Vous pouvez implémenter une notification toast ici
                console.log(`Il y a ${alertesCount} produits nécessitant une attention urgente`);
            }
        });
    </script>
</body>
</html>