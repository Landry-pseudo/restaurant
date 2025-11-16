<?php
// gestion_menu.php
session_start();
require_once 'config.php';
verifier_connexion();

session_start();

// Activer l'affichage des erreurs (à désactiver en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

verifier_connexion();

// Récupérer les catégories
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();

// Récupérer les plats avec leurs catégories
$plats = $pdo->query("
    SELECT p.*, c.nom as categorie_nom 
    FROM plats p 
    LEFT JOIN categories c ON p.categorie_id = c.id 
    ORDER BY c.nom, p.nom
")->fetchAll();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'ajouter_plat') {
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $categorie_id = $_POST['categorie_id'];
        $disponible = isset($_POST['disponible']) ? 1 : 0;
        
        // Gestion de l'upload d'image
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/uploads/plats/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image_path = $file_path;
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO plats (nom, description, prix, categorie_id, disponible, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $description, $prix, $categorie_id, $disponible, $image_path]);
        
        $_SESSION['message'] = "Plat ajouté avec succès!";
        header("Location: gestion_menu.php");
        exit();
    }
    
    if ($action === 'modifier_plat') {
        $id = $_POST['id'];
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $categorie_id = $_POST['categorie_id'];
        $disponible = isset($_POST['disponible']) ? 1 : 0;
        
        // Gestion de l'upload d'image
        $image_path = $_POST['image_actuelle'] ?? null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/plats/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Supprimer l'ancienne image si elle existe
            if ($image_path && file_exists($image_path)) {
                unlink($image_path);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image_path = $file_path;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE plats SET nom = ?, description = ?, prix = ?, categorie_id = ?, disponible = ?, image_path = ? WHERE id = ?");
        $stmt->execute([$nom, $description, $prix, $categorie_id, $disponible, $image_path, $id]);
        
        $_SESSION['message'] = "Plat modifié avec succès!";
        header("Location: gestion_menu.php");
        exit();
    }
    
    if ($action === 'supprimer_plat') {
        $id = $_POST['id'];
        
        // Récupérer le chemin de l'image pour la supprimer
        $stmt = $pdo->prepare("SELECT image_path FROM plats WHERE id = ?");
        $stmt->execute([$id]);
        $plat = $stmt->fetch();
        
        if ($plat && $plat['image_path'] && file_exists($plat['image_path'])) {
            unlink($plat['image_path']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM plats WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Plat supprimé avec succès!";
        header("Location: gestion_menu.php");
        exit();
    }
    
    if ($action === 'ajouter_categorie') {
        $nom = $_POST['nom_categorie'];
        
        $stmt = $pdo->prepare("INSERT INTO categories (nom) VALUES (?)");
        $stmt->execute([$nom]);
        
        $_SESSION['message'] = "Catégorie ajoutée avec succès!";
        header("Location: gestion_menu.php");
        exit();
    }
    
    if ($action === 'supprimer_categorie') {
        $id = $_POST['id'];
        
        // Vérifier s'il y a des plats dans cette catégorie
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM plats WHERE categorie_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            // Déplacer les plats vers une catégorie par défaut (0 ou une catégorie spéciale)
            $stmt = $pdo->prepare("UPDATE plats SET categorie_id = NULL WHERE categorie_id = ?");
            $stmt->execute([$id]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Catégorie supprimée avec succès!";
        header("Location: gestion_menu.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Menu - Le Gourmet Français</title>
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
        }
        
        .main-content {
            margin-left: 260px;
            padding: 30px;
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
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .table th {
            font-weight: 600;
            color: #495057;
            border-top: none;
        }
        
        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
            border-radius: 6px;
        }
        
        .plat-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        
        .plat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        .plat-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 1;
        }
        
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            margin: 0 2px;
        }
        
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
            background: transparent;
        }
        
        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: var(--primary-color);
        }
        
        .image-preview {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            display: none;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
            
            .main-content {
                margin-left: 80px;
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
                    <a class="nav-link active" href="gestion_menu.php">
                        <i class="bi bi-menu-button"></i>
                        <span>Gestion du Menu</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="personnel_management.php">
                        <i class="bi bi-people"></i>
                        <span>Gestion du Personnel</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="commandes_management.php">
                        <i class="bi bi-list-check"></i>
                        <span>Suivi des Commandes</span>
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
            <h1 class="h2 mb-0">Gestion du Menu</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ajouterPlatModal">
                    <i class="bi bi-plus-circle me-1"></i> Ajouter un Plat
                </button>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= $_SESSION['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); endif; ?>

        <ul class="nav nav-tabs mb-4" id="menuTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="plats-tab" data-bs-toggle="tab" data-bs-target="#plats" type="button" role="tab">
                    <i class="bi bi-egg-fried me-1"></i> Tous les Plats
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">
                    <i class="bi bi-tags me-1"></i> Catégories
                </button>
            </li>
        </ul>

        <div class="tab-content" id="menuTabsContent">
            <!-- Tab Tous les Plats -->
            <div class="tab-pane fade show active" id="plats" role="tabpanel">
                <div class="row">
                    <?php foreach ($plats as $plat): ?>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card plat-card">
                            <div class="position-relative">
                            <img src="<?= isset($plat['image_path']) && !empty($plat['image_path']) ? $plat['image_path'] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80' ?>" 
                            class="plat-image" alt="<?= htmlspecialchars($plat['nom']) ?>">
                                <span class="badge bg-primary category-badge"><?= htmlspecialchars($plat['categorie_nom']) ?></span>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0"><?= htmlspecialchars($plat['nom']) ?></h5>
                                    <span class="badge bg-<?= $plat['disponible'] ? 'success' : 'danger' ?>">
                                        <?= $plat['disponible'] ? 'Disponible' : 'Indisponible' ?>
                                    </span>
                                </div>
                                <p class="card-text text-muted small"><?= htmlspecialchars($plat['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 class="text-primary mb-0"><?= number_format($plat['prix'], 2) ?> €</h4>
                                    <div class="action-buttons">
                                    <button class="btn btn-sm btn-outline-primary" 
        data-bs-toggle="modal" 
        data-bs-target="#modifierPlatModal"
        data-id="<?= $plat['id'] ?>"
        data-nom="<?= htmlspecialchars($plat['nom']) ?>"
        data-description="<?= htmlspecialchars($plat['description']) ?>"
        data-prix="<?= $plat['prix'] ?>"
        data-categorie="<?= $plat['categorie_id'] ?>"
        data-disponible="<?= $plat['disponible'] ?>"
        data-image="<?= isset($plat['image_path']) ? $plat['image_path'] : '' ?>">
    <i class="bi bi-pencil"></i>
</button>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#supprimerPlatModal"
                                                data-id="<?= $plat['id'] ?>"
                                                data-nom="<?= htmlspecialchars($plat['nom']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tab Catégories -->
            <div class="tab-pane fade" id="categories" role="tabpanel">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Gestion des Catégories</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#ajouterCategorieModal">
                            <i class="bi bi-plus-circle me-1"></i> Nouvelle Catégorie
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Nombre de Plats</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $categorie): 
                                    $count = $pdo->query("SELECT COUNT(*) FROM plats WHERE categorie_id = " . $categorie['id'])->fetchColumn();
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary"><?= htmlspecialchars($categorie['nom']) ?></span>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?= $count ?> plat(s)</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#supprimerCategorieModal"
                                                    data-id="<?= $categorie['id'] ?>"
                                                    data-nom="<?= htmlspecialchars($categorie['nom']) ?>"
                                                    data-count="<?= $count ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajouter Plat -->
    <div class="modal fade" id="ajouterPlatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un Nouveau Plat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="gestion_menu.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="ajouter_plat">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom du plat</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Catégorie</label>
                                <select class="form-select" name="categorie_id" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    <?php foreach ($categories as $categorie): ?>
                                    <option value="<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prix (€)</label>
                                <input type="number" class="form-control" name="prix" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Statut</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="disponible" id="disponible" checked>
                                    <label class="form-check-label" for="disponible">Disponible</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image du plat</label>
                            <input type="file" class="form-control" name="image" accept="image/*" id="imageInput">
                            <img id="imagePreview" class="image-preview mt-2" src="" alt="Aperçu de l'image">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter le Plat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Modifier Plat -->
    <div class="modal fade" id="modifierPlatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le Plat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="gestion_menu.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="modifier_plat">
                        <input type="hidden" name="id" id="modifier_id">
                        <input type="hidden" name="image_actuelle" id="modifier_image_actuelle">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom du plat</label>
                                <input type="text" class="form-control" name="nom" id="modifier_nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Catégorie</label>
                                <select class="form-select" name="categorie_id" id="modifier_categorie" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    <?php foreach ($categories as $categorie): ?>
                                    <option value="<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="modifier_description" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prix (€)</label>
                                <input type="number" class="form-control" name="prix" id="modifier_prix" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Statut</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="disponible" id="modifier_disponible">
                                    <label class="form-check-label" for="modifier_disponible">Disponible</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image du plat</label>
                            <input type="file" class="form-control" name="image" accept="image/*" id="modifier_imageInput">
                            <img id="modifier_imagePreview" class="image-preview mt-2" src="" alt="Aperçu de l'image">
                            <div id="currentImage" class="mt-2"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Modifier le Plat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Supprimer Plat -->
    <div class="modal fade" id="supprimerPlatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Supprimer le Plat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="gestion_menu.php">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="supprimer_plat">
                        <input type="hidden" name="id" id="supprimer_id">
                        <p>Êtes-vous sûr de vouloir supprimer le plat <strong id="supprimer_nom"></strong> ?</p>
                        <p class="text-danger">Cette action est irréversible.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Ajouter Catégorie -->
    <div class="modal fade" id="ajouterCategorieModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une Catégorie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="gestion_menu.php">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="ajouter_categorie">
                        <div class="mb-3">
                            <label class="form-label">Nom de la catégorie</label>
                            <input type="text" class="form-control" name="nom_categorie" required>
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

    <!-- Modal Supprimer Catégorie -->
    <div class="modal fade" id="supprimerCategorieModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Supprimer la Catégorie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="gestion_menu.php">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="supprimer_categorie">
                        <input type="hidden" name="id" id="supprimer_categorie_id">
                        <p>Êtes-vous sûr de vouloir supprimer la catégorie <strong id="supprimer_categorie_nom"></strong> ?</p>
                        <p class="text-danger" id="supprimer_categorie_message"></p>
                        <p class="text-danger">Cette action est irréversible.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script pour l'aperçu de l'image
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('modifier_imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('modifier_imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Script pour le modal de modification
        const modifierPlatModal = document.getElementById('modifierPlatModal');
        modifierPlatModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nom = button.getAttribute('data-nom');
            const description = button.getAttribute('data-description');
            const prix = button.getAttribute('data-prix');
            const categorie = button.getAttribute('data-categorie');
            const disponible = button.getAttribute('data-disponible');
            const image = button.getAttribute('data-image');
            
            document.getElementById('modifier_id').value = id;
            document.getElementById('modifier_nom').value = nom;
            document.getElementById('modifier_description').value = description;
            document.getElementById('modifier_prix').value = prix;
            document.getElementById('modifier_categorie').value = categorie;
            document.getElementById('modifier_disponible').checked = disponible === '1';
            document.getElementById('modifier_image_actuelle').value = image;
            
            // Afficher l'image actuelle
            const currentImageDiv = document.getElementById('currentImage');
            if (image) {
                currentImageDiv.innerHTML = `
                    <p class="small text-muted">Image actuelle:</p>
                    <img src="${image}" class="image-preview" style="display: block;">
                `;
            } else {
                currentImageDiv.innerHTML = '<p class="small text-muted">Aucune image</p>';
            }
            
            // Cacher l'aperçu de la nouvelle image
            document.getElementById('modifier_imagePreview').style.display = 'none';
        });

        // Script pour le modal de suppression de plat
        const supprimerPlatModal = document.getElementById('supprimerPlatModal');
        supprimerPlatModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nom = button.getAttribute('data-nom');
            
            document.getElementById('supprimer_id').value = id;
            document.getElementById('supprimer_nom').textContent = nom;
        });

        // Script pour le modal de suppression de catégorie
        const supprimerCategorieModal = document.getElementById('supprimerCategorieModal');
        supprimerCategorieModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nom = button.getAttribute('data-nom');
            const count = button.getAttribute('data-count');
            
            document.getElementById('supprimer_categorie_id').value = id;
            document.getElementById('supprimer_categorie_nom').textContent = nom;
            
            if (count > 0) {
                document.getElementById('supprimer_categorie_message').textContent = 
                    `Attention: Cette catégorie contient ${count} plat(s). Les plats seront déplacés dans "Non classé".`;
            } else {
                document.getElementById('supprimer_categorie_message').textContent = 
                    'Cette catégorie ne contient aucun plat.';
            }
        });
    </script>
</body>
</html>