<?php
// suivis_commande.php
session_start();
require_once 'config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Vérifier la connexion et les permissions
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Traitement des actions
$action = $_GET['action'] ?? '';
$message = '';
$message_type = 'info'; // Type de message: info, success, warning, danger

// Ajouter une commande
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_commande'])) {
    try {
        $client_nom = $_POST['client_nom'];
        $client_tel = $_POST['client_tel'];
        $plats = $_POST['plats'];
        $quantites = $_POST['quantites'];
        $notes = $_POST['notes'] ?? '';
        $type_commande = $_POST['type_commande'];
        $employe_id = $_SESSION['admin_id'];
        
        // Calculer le montant total
        $montant_total = 0;
        foreach ($plats as $index => $plat_id) {
            $quantite = $quantites[$index];
            $plat = $pdo->query("SELECT prix FROM plats WHERE id = $plat_id")->fetch();
            $montant_total += $plat['prix'] * $quantite;
        }
        
        // Générer un numéro de commande unique
        $numero_commande = 'CMD' . date('YmdHis') . rand(100, 999);
        
        // Vérifier si la table a les bonnes colonnes
        $table_info = $pdo->query("DESCRIBE commandes")->fetchAll();
        $columns = array_column($table_info, 'Field');
        
        // Insérer la commande avec les colonnes disponibles
        if (in_array('client_nom', $columns)) {
            // Structure moderne avec toutes les colonnes
            $stmt = $pdo->prepare("INSERT INTO commandes (numero_commande, client_nom, client_telephone, notes, type_commande, montant_total, employe_id, statut) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, 'en_attente')");
            $stmt->execute([$numero_commande, $client_nom, $client_tel, $notes, $type_commande, $montant_total, $employe_id]);
        } else {
            // Structure ancienne (fallback)
            $stmt = $pdo->prepare("INSERT INTO commandes (numero_commande, montant_total, statut) 
                                  VALUES (?, ?, 'en_attente')");
            $stmt->execute([$numero_commande, $montant_total]);
        }
        
        $commande_id = $pdo->lastInsertId();
        
        // Vérifier si la table details_commande existe
        try {
            $pdo->query("SELECT 1 FROM details_commande LIMIT 1");
            
            // Insérer les détails de la commande
            foreach ($plats as $index => $plat_id) {
                $quantite = $quantites[$index];
                $plat = $pdo->query("SELECT prix FROM plats WHERE id = $plat_id")->fetch();
                
                $stmt = $pdo->prepare("INSERT INTO details_commande (commande_id, plat_id, quantite, prix_unitaire) 
                                      VALUES (?, ?, ?, ?)");
                $stmt->execute([$commande_id, $plat_id, $quantite, $plat['prix']]);
            }
        } catch (PDOException $e) {
            // Table details_commande n'existe pas, on continue sans
            $message = "Commande ajoutée mais détails non enregistrés (table manquante). Numéro: $numero_commande";
            $message_type = 'warning';
        }
        
        $message = "Commande ajoutée avec succès! Numéro: $numero_commande";
        $message_type = 'success';
    } catch (PDOException $e) {
        $message = "Erreur lors de l'ajout de la commande: " . $e->getMessage();
        $message_type = 'danger';
    }
}

// Changer le statut d'une commande
if ($action === 'changer_statut' && isset($_GET['id']) && isset($_GET['statut'])) {
    $commande_id = $_GET['id'];
    $nouveau_statut = $_GET['statut'];
    
    try {
        $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
        $stmt->execute([$nouveau_statut, $commande_id]);
        
        // Message de confirmation selon le statut
        $statut_messages = [
            'confirmee' => "Commande confirmée avec succès!",
            'en_preparation' => "Commande en préparation!",
            'pret' => "Commande prête!",
            'servie' => "Commande servie!",
            'annulee' => "Commande annulée!"
        ];
        
        $message = $statut_messages[$nouveau_statut] ?? "Statut de la commande mis à jour avec succès!";
        $message_type = 'success';
        
        // Rediriger pour éviter la resoumission du formulaire
        header("Location: suivis_commande.php?message=" . urlencode($message) . "&message_type=" . $message_type);
        exit();
    } catch (PDOException $e) {
        $message = "Erreur lors de la mise à jour du statut: " . $e->getMessage();
        $message_type = 'danger';
    }
}

// Récupérer les commandes
$statut_filter = $_GET['statut'] ?? 'tous';
$where_clause = "";
if ($statut_filter !== 'tous') {
    $where_clause = "WHERE c.statut = '$statut_filter'";
}

try {
    $commandes = $pdo->query("
        SELECT c.*, e.nom as employe_nom, e.prenom as employe_prenom 
        FROM commandes c 
        LEFT JOIN employes e ON c.employe_id = e.id 
        $where_clause
        ORDER BY c.date_commande DESC
    ")->fetchAll();
} catch (PDOException $e) {
    $commandes = [];
    $message = "Erreur lors de la récupération des commandes: " . $e->getMessage();
    $message_type = 'danger';
}

// Récupérer les plats pour le formulaire d'ajout
try {
    $plats = $pdo->query("SELECT * FROM plats WHERE disponible = 1 ORDER BY nom")->fetchAll();
} catch (PDOException $e) {
    $plats = [];
    $message = "Erreur lors de la récupération des plats: " . $e->getMessage();
    $message_type = 'danger';
}

// Récupérer les statistiques des commandes
try {
    $stats_commandes = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
            SUM(CASE WHEN statut = 'confirmee' THEN 1 ELSE 0 END) as confirmees,
            SUM(CASE WHEN statut = 'en_preparation' THEN 1 ELSE 0 END) as en_preparation,
            SUM(CASE WHEN statut = 'pret' THEN 1 ELSE 0 END) as pret,
            SUM(CASE WHEN statut = 'servie' THEN 1 ELSE 0 END) as servies,
            SUM(CASE WHEN statut = 'annulee' THEN 1 ELSE 0 END) as annulees
        FROM commandes
    ")->fetch();
} catch (PDOException $e) {
    $stats_commandes = [
        'total' => 0,
        'en_attente' => 0,
        'confirmees' => 0,
        'en_preparation' => 0,
        'pret' => 0,
        'servies' => 0,
        'annulees' => 0
    ];
    $message = "Erreur lors de la récupération des statistiques: " . $e->getMessage();
    $message_type = 'danger';
}

// Afficher le message depuis l'URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['message_type'] ?? 'info';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Commandes - Le Gourmet Français</title>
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
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s;
        }
        
        @media (max-width: 992px) {
            .main-content {
                margin-left: 80px;
            }
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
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
        
        .commande-card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
            border: none;
            transition: all 0.3s ease;
        }
        
        .commande-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .badge-statut {
            font-weight: 500;
            padding: 0.5em 0.8em;
            border-radius: 6px;
        }
        
        .filtre-active {
            font-weight: 600;
            border-bottom: 3px solid var(--accent-color);
        }
        
        .btn-action {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
        }
        
        .statut-en_attente { background-color: var(--warning-color); color: white; }
        .statut-confirmee { background-color: #17a2b8; color: white; }
        .statut-en_preparation { background-color: var(--accent-color); color: white; }
        .statut-pret { background-color: var(--success-color); color: white; }
        .statut-servie { background-color: #6c757d; color: white; }
        .statut-annulee { background-color: var(--danger-color); color: white; }
        
        .table th {
            font-weight: 600;
            color: #495057;
            border-top: none;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .refresh-button {
            position: fixed;
            bottom: 30px;
            right: 100px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-color) 0%, #2980b9 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 20px rgba(52, 152, 219, 0.3);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .refresh-button:hover {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
            color: white;
        }
        
        .add-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--success-color) 0%, #229954 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 20px rgba(39, 174, 96, 0.3);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
            color: white;
        }
        
        .plat-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <!-- Inclure la sidebar -->
    <!-- <?php include 'sidebar.php'; ?> -->
    <div class="row">
        <div class="col-md-12">
            <a href="dashboard_admin.php">retour</a>
        </div>
    </div>
    <div class="main-content">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
            <h1 class="h2 mb-0">Suivi des Commandes</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <div class="btn-group me-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="actualiserPage()">
                        <i class="bi bi-arrow-clockwise me-1"></i> Actualiser
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ajouterCommandeModal">
                        <i class="bi bi-plus-circle me-1"></i> Nouvelle Commande
                    </button>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <?php if ($message_type === 'success'): ?>
                <i class="bi bi-check-circle-fill me-2" style="font-size: 1.2rem;"></i>
                <?php elseif ($message_type === 'danger'): ?>
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.2rem;"></i>
                <?php elseif ($message_type === 'warning'): ?>
                <i class="bi bi-exclamation-circle-fill me-2" style="font-size: 1.2rem;"></i>
                <?php else: ?>
                <i class="bi bi-info-circle-fill me-2" style="font-size: 1.2rem;"></i>
                <?php endif; ?>
                <div><?= $message ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body text-center">
                        <h6 class="card-title text-muted">Total</h6>
                        <h3 class="card-text text-dark"><?= $stats_commandes['total'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body text-center">
                        <h6 class="card-title text-muted">En Attente</h6>
                        <h3 class="card-text text-dark"><?= $stats_commandes['en_attente'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body text-center">
                        <h6 class="card-title text-muted">Confirmées</h6>
                        <h3 class="card-text text-dark"><?= $stats_commandes['confirmees'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body text-center">
                        <h6 class="card-title text-muted">En Préparation</h6>
                        <h3 class="card-text text-dark"><?= $stats_commandes['en_preparation'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body text-center">
                        <h6 class="card-title text-muted">Prêtes</h6>
                        <h3 class="card-text text-dark"><?= $stats_commandes['pret'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body text-center">
                        <h6 class="card-title text-muted">Servies</h6>
                        <h3 class="card-text text-dark"><?= $stats_commandes['servies'] ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap">
                    <a href="?statut=tous" class="btn btn-sm <?= $statut_filter === 'tous' ? 'btn-primary' : 'btn-outline-primary' ?> me-2 mb-2">
                        Toutes (<?= $stats_commandes['total'] ?>)
                    </a>
                    <a href="?statut=en_attente" class="btn btn-sm <?= $statut_filter === 'en_attente' ? 'btn-warning' : 'btn-outline-warning' ?> me-2 mb-2">
                        En Attente (<?= $stats_commandes['en_attente'] ?>)
                    </a>
                    <a href="?statut=confirmee" class="btn btn-sm <?= $statut_filter === 'confirmee' ? 'btn-info' : 'btn-outline-info' ?> me-2 mb-2">
                        Confirmées (<?= $stats_commandes['confirmees'] ?>)
                    </a>
                    <a href="?statut=en_preparation" class="btn btn-sm <?= $statut_filter === 'en_preparation' ? 'btn-primary' : 'btn-outline-primary' ?> me-2 mb-2">
                        En Préparation (<?= $stats_commandes['en_preparation'] ?>)
                    </a>
                    <a href="?statut=pret" class="btn btn-sm <?= $statut_filter === 'pret' ? 'btn-success' : 'btn-outline-success' ?> me-2 mb-2">
                        Prêtes (<?= $stats_commandes['pret'] ?>)
                    </a>
                    <a href="?statut=servie" class="btn btn-sm <?= $statut_filter === 'servie' ? 'btn-secondary' : 'btn-outline-secondary' ?> me-2 mb-2">
                        Servies (<?= $stats_commandes['servies'] ?>)
                    </a>
                    <a href="?statut=annulee" class="btn btn-sm <?= $statut_filter === 'annulee' ? 'btn-danger' : 'btn-outline-danger' ?> me-2 mb-2">
                        Annulées (<?= $stats_commandes['annulees'] ?>)
                    </a>
                </div>
            </div>
        </div>

        <!-- Liste des commandes -->
        <div class="row">
            <?php foreach ($commandes as $commande): ?>
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card commande-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><?= htmlspecialchars($commande['numero_commande']) ?></h6>
                        <span class="badge badge-statut statut-<?= $commande['statut'] ?>">
                            <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Client:</span>
                            <strong><?= htmlspecialchars($commande['client_nom'] ?? 'Non spécifié') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Téléphone:</span>
                            <span><?= htmlspecialchars($commande['client_telephone'] ?? 'Non spécifié') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Type:</span>
                            <span class="text-capitalize"><?= htmlspecialchars($commande['type_commande'] ?? 'Non spécifié') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Montant:</span>
                            <strong><?= number_format($commande['montant_total'], 2) ?> €</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Date:</span>
                            <span><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></span>
                        </div>
                        <?php if (!empty($commande['notes'])): ?>
                        <div class="mb-3">
                            <small class="text-muted">Notes:</small>
                            <p class="mb-0 small"><?= htmlspecialchars($commande['notes']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Actions -->
                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($commande['statut'] === 'en_attente'): ?>
                            <a href="suivis_commande.php?action=changer_statut&id=<?= $commande['id'] ?>&statut=confirmee" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check-lg"></i> Confirmer
                            </a>
                            <a href="suivis_commande.php?action=changer_statut&id=<?= $commande['id'] ?>&statut=annulee" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-lg"></i> Annuler
                            </a>
                            <?php elseif ($commande['statut'] === 'confirmee'): ?>
                            <a href="suivis_commande.php?action=changer_statut&id=<?= $commande['id'] ?>&statut=en_preparation" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-gear"></i> Préparer
                            </a>
                            <?php elseif ($commande['statut'] === 'en_preparation'): ?>
                            <a href="suivis_commande.php?action=changer_statut&id=<?= $commande['id'] ?>&statut=pret" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-check2-all"></i> Prête
                            </a>
                            <?php elseif ($commande['statut'] === 'pret'): ?>
                            <a href="suivis_commande.php?action=changer_statut&id=<?= $commande['id'] ?>&statut=servie" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-truck"></i> Servie
                            </a>
                            <?php endif; ?>
                            
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#detailsCommandeModal<?= $commande['id'] ?>">
                                <i class="bi bi-eye"></i> Détails
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Détails Commande -->
            <div class="modal fade" id="detailsCommandeModal<?= $commande['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Détails de la commande <?= $commande['numero_commande'] ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <?php
                            // Récupérer les détails de la commande
                            $details_commande = [];
                            try {
                                $details_commande = $pdo->query("
                                    SELECT dc.*, p.nom as plat_nom, p.description as plat_description 
                                    FROM details_commande dc 
                                    JOIN plats p ON dc.plat_id = p.id 
                                    WHERE dc.commande_id = " . $commande['id']
                                )->fetchAll();
                            } catch (PDOException $e) {
                                // Table details_commande n'existe pas
                                $details_commande = [];
                            }
                            ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <p><strong>Client:</strong> <?= htmlspecialchars($commande['client_nom'] ?? 'Non spécifié') ?></p>
                                    <p><strong>Téléphone:</strong> <?= htmlspecialchars($commande['client_telephone'] ?? 'Non spécifié') ?></p>
                                    <p><strong>Type:</strong> <?= ucfirst($commande['type_commande'] ?? 'Non spécifié') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></p>
                                    <p><strong>Statut:</strong> <span class="badge badge-statut statut-<?= $commande['statut'] ?>"><?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?></span></p>
                                    <p><strong>Total:</strong> <?= number_format($commande['montant_total'], 2) ?> €</p>
                                </div>
                            </div>
                            
                            <?php if (!empty($details_commande)): ?>
                            <h6>Plats commandés:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Plat</th>
                                            <th>Quantité</th>
                                            <th>Prix unitaire</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($details_commande as $detail): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($detail['plat_nom']) ?></td>
                                            <td><?= $detail['quantite'] ?></td>
                                            <td><?= number_format($detail['prix_unitaire'], 2) ?> €</td>
                                            <td><?= number_format($detail['prix_unitaire'] * $detail['quantite'], 2) ?> €</td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <tr class="table-primary">
                                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                            <td><strong><?= number_format($commande['montant_total'], 2) ?> €</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Les détails de cette commande ne sont pas disponibles.
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($commande['notes'])): ?>
                            <div class="mt-3">
                                <h6>Notes:</h6>
                                <p class="border-start border-3 ps-3 py-2"><?= htmlspecialchars($commande['notes']) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($commandes)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 3rem; color: #6c757d;"></i>
            <h4 class="mt-3">Aucune commande trouvée</h4>
            <p class="text-muted">Aucune commande ne correspond aux critères sélectionnés.</p>
            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#ajouterCommandeModal">
                <i class="bi bi-plus-circle me-1"></i> Ajouter une commande
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Boutons flottants -->
    <a href="#" class="refresh-button" onclick="actualiserPage()">
        <i class="bi bi-arrow-clockwise"></i>
    </a>
    
    <a href="#" class="add-button" data-bs-toggle="modal" data-bs-target="#ajouterCommandeModal">
        <i class="bi bi-plus-lg"></i>
    </a>

    <!-- Modal Ajouter Commande -->
    <div class="modal fade" id="ajouterCommandeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle Commande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="client_nom" class="form-label">Nom du client *</label>
                                <input type="text" class="form-control" id="client_nom" name="client_nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="client_tel" class="form-label">Téléphone *</label>
                                <input type="tel" class="form-control" id="client_tel" name="client_tel" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="type_commande" class="form-label">Type de commande *</label>
                                <select class="form-select" id="type_commande" name="type_commande" required>
                                    <option value="sur_place">Sur place</option>
                                    <option value="a_emporter">À emporter</option>
                                    <option value="livraison">Livraison</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Plats commandés *</label>
                            <div id="plats-container">
                                <div class="plat-item mb-3">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Plat</label>
                                            <select class="form-select plat-select" name="plats[]" required>
                                                <option value="">Sélectionner un plat</option>
                                                <?php foreach ($plats as $plat): ?>
                                                <option value="<?= $plat['id'] ?>" data-prix="<?= $plat['prix'] ?>">
                                                    <?= htmlspecialchars($plat['nom']) ?> - <?= number_format($plat['prix'], 2) ?> €
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Quantité</label>
                                            <input type="number" class="form-control quantite-input" name="quantites[]" min="1" value="1" required>
                                        </div>
                                        <div class="col-md-2 mb-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-plat" style="display: none;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="ajouter-plat">
                                <i class="bi bi-plus-circle"></i> Ajouter un autre plat
                            </button>
                        </div>
                        
                        <div class="mb-3">
                            <label for="montant_total" class="form-label">Montant total</label>
                            <input type="text" class="form-control" id="montant_total" readonly value="0.00 €">
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (optionnel)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Instructions spéciales, allergies, etc."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary" name="ajouter_commande">Créer la commande</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function actualiserPage() {
            window.location.reload();
        }
        
        // Calcul du montant total
        function calculerTotal() {
            let total = 0;
            document.querySelectorAll('.plat-item').forEach(item => {
                const select = item.querySelector('.plat-select');
                const quantiteInput = item.querySelector('.quantite-input');
                
                if (select.value && quantiteInput.value) {
                    const prix = parseFloat(select.options[select.selectedIndex].getAttribute('data-prix'));
                    const quantite = parseInt(quantiteInput.value);
                    total += prix * quantite;
                }
            });
            
            document.getElementById('montant_total').value = total.toFixed(2) + ' €';
        }
        
        // Ajouter un nouveau champ plat
        document.getElementById('ajouter-plat').addEventListener('click', function() {
            const container = document.getElementById('plats-container');
            const newPlat = container.querySelector('.plat-item').cloneNode(true);
            
            // Réinitialiser les valeurs
            newPlat.querySelector('.plat-select').selectedIndex = 0;
            newPlat.querySelector('.quantite-input').value = 1;
            newPlat.querySelector('.remove-plat').style.display = 'block';
            
            container.appendChild(newPlat);
            
            // Ajouter les écouteurs d'événements
            newPlat.querySelector('.plat-select').addEventListener('change', calculerTotal);
            newPlat.querySelector('.quantite-input').addEventListener('input', calculerTotal);
            newPlat.querySelector('.remove-plat').addEventListener('click', function() {
                if (document.querySelectorAll('.plat-item').length > 1) {
                    newPlat.remove();
                    calculerTotal();
                }
            });
        });
        
        // Supprimer un plat
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-plat')) {
                const platItem = e.target.closest('.plat-item');
                if (document.querySelectorAll('.plat-item').length > 1) {
                    platItem.remove();
                    calculerTotal();
                }
            }
        });
        
        // Initialiser les écouteurs d'événements
        document.querySelectorAll('.plat-select').forEach(select => {
            select.addEventListener('change', calculerTotal);
        });
        
        document.querySelectorAll('.quantite-input').forEach(input => {
            input.addEventListener('input', calculerTotal);
        });
        
        // Calcul initial
        calculerTotal();
        
        // Afficher les boutons de suppression si nécessaire
        document.querySelectorAll('.remove-plat').forEach(btn => {
            if (document.querySelectorAll('.plat-item').length > 1) {
                btn.style.display = 'block';
            }
        });
    </script>
</body>
</html>