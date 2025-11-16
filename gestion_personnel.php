<?php
// gestion_personnel.php
session_start();
require_once 'config.php';
verifier_connexion();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Vérification des permissions
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'administrateur') {
    header('Location: dashboard_admin.php');
    exit();
}

// Traitement des actions
$action = $_GET['action'] ?? '';

// Ajouter un employé
if ($action === 'ajouter' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $salaire = $_POST['salaire'];
    $date_embauche = $_POST['date_embauche'];
    
    // Hachage du mot de passe
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO employes (nom, prenom, email, mot_de_passe, role, salaire, date_embauche, actif) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->execute([$nom, $prenom, $email, $mot_de_passe, $role, $salaire, $date_embauche]);
    
    header('Location: gestion_personnel.php?success=1');
    exit();
}

// Modifier un employé
if ($action === 'modifier' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $salaire = $_POST['salaire'];
    
    $stmt = $pdo->prepare("UPDATE employes SET nom = ?, prenom = ?, email = ?, role = ?, salaire = ? WHERE id = ?");
    $stmt->execute([$nom, $prenom, $email, $role, $salaire, $id]);
    
    header('Location: gestion_personnel.php?success=2');
    exit();
}

// Supprimer un employé
if ($action === 'supprimer' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("UPDATE employes SET actif = 0 WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: gestion_personnel.php?success=3');
    exit();
}

// Gestion des congés
if ($action === 'approuver_conge' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("UPDATE conges SET statut = 'approuve' WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: gestion_personnel.php?tab=conges&success=4');
    exit();
}

if ($action === 'refuser_conge' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("UPDATE conges SET statut = 'refuse' WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: gestion_personnel.php?tab=conges&success=5');
    exit();
}

// Récupération des données
$employes = $pdo->query("SELECT * FROM employes WHERE actif = 1 ORDER BY nom, prenom")->fetchAll();
$conges = $pdo->query("SELECT c.*, e.nom, e.prenom FROM conges c JOIN employes e ON c.employe_id = e.id ORDER BY c.date_demande DESC")->fetchAll();
$horaires = $pdo->query("SELECT h.*, e.nom, e.prenom FROM horaires_employes h JOIN employes e ON h.employe_id = e.id ORDER BY h.semaine DESC")->fetchAll();

// Déterminer l'onglet actif
$tab_actif = $_GET['tab'] ?? 'employes';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Personnel - Le Gourmet Français</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        /* Styles similaires au dashboard */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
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
        
        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid var(--accent-color);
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
            }
        }
    </style>
</head>
<body>
    <!-- Inclure la même sidebar que le dashboard -->
    <!-- <?php include 'sidebar.php'; ?> -->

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
                    <a class="nav-link active" href="dashboard_admin.php">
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
                    <a class="nav-link" href="suivis_commandes.php">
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
            <h1 class="h2 mb-0">Gestion du Personnel</h1>
        </div>

        <!-- Messages de succès -->
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <?php
            $messages = [
                1 => "Employé ajouté avec succès.",
                2 => "Employé modifié avec succès.",
                3 => "Employé désactivé avec succès.",
                4 => "Congé approuvé avec succès.",
                5 => "Congé refusé avec succès."
            ];
            echo $messages[$_GET['success']] ?? "Opération réussie.";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- Onglets -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?= $tab_actif === 'employes' ? 'active' : '' ?>" href="?tab=employes">Employés</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab_actif === 'conges' ? 'active' : '' ?>" href="?tab=conges">Congés & Absences</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab_actif === 'horaires' ? 'active' : '' ?>" href="?tab=horaires">Horaires & Planning</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab_actif === 'ajouter' ? 'active' : '' ?>" href="?tab=ajouter">Ajouter un Employé</a>
            </li>
        </ul>

        <!-- Contenu des onglets -->
        <?php if ($tab_actif === 'employes'): ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Liste des Employés</h5>
                <a href="?tab=ajouter" class="btn btn-sm btn-primary">
                    <i class="bi bi-person-plus me-1"></i> Nouvel Employé
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom & Prénom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Salaire</th>
                                <th>Date d'Embauche</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employes as $employe): ?>
                            <tr>
                                <td><?= htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']) ?></td>
                                <td><?= htmlspecialchars($employe['email']) ?></td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($employe['role']) ?></span></td>
                                <td><?= number_format($employe['salaire'], 2) ?> €</td>
                                <td><?= date('d/m/Y', strtotime($employe['date_embauche'])) ?></td>
                                <td>
                                    <a href="?tab=modifier&id=<?= $employe['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?action=supprimer&id=<?= $employe['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir désactiver cet employé ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($tab_actif === 'conges'): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Demandes de Congés</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Employé</th>
                                <th>Type</th>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($conges as $conge): ?>
                            <tr>
                                <td><?= htmlspecialchars($conge['prenom'] . ' ' . $conge['nom']) ?></td>
                                <td><?= htmlspecialchars($conge['type_conge']) ?></td>
                                <td><?= date('d/m/Y', strtotime($conge['date_debut'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($conge['date_fin'])) ?></td>
                                <td>
                                    <?php
                                    $badge_class = [
                                        'en_attente' => 'warning',
                                        'approuve' => 'success',
                                        'refuse' => 'danger'
                                    ][$conge['statut']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $badge_class ?>">
                                        <?= ucfirst($conge['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($conge['statut'] === 'en_attente'): ?>
                                    <a href="?action=approuver_conge&id=<?= $conge['id'] ?>&tab=conges" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-check-lg"></i> Approuver
                                    </a>
                                    <a href="?action=refuser_conge&id=<?= $conge['id'] ?>&tab=conges" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-lg"></i> Refuser
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($tab_actif === 'horaires'): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Planning des Horaires</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i> Semaine précédente
                        </button>
                        <span class="mx-2">Semaine du 12 au 18 Juin 2023</span>
                        <button class="btn btn-outline-primary">
                            Semaine suivante <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                    <button class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter un Horaire
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Employé</th>
                                <th>Lundi</th>
                                <th>Mardi</th>
                                <th>Mercredi</th>
                                <th>Jeudi</th>
                                <th>Vendredi</th>
                                <th>Samedi</th>
                                <th>Dimanche</th>
                                <th>Heures Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employes as $employe): ?>
                            <tr>
                                <td><?= htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']) ?></td>
                                <td>09:00-17:00</td>
                                <td>09:00-17:00</td>
                                <td>09:00-17:00</td>
                                <td>09:00-17:00</td>
                                <td>09:00-17:00</td>
                                <td>Repos</td>
                                <td>Repos</td>
                                <td>40h</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($tab_actif === 'ajouter'): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ajouter un Nouvel Employé</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=ajouter">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Sélectionner un rôle</option>
                                <option value="serveur">Serveur</option>
                                <option value="cuisinier">Cuisinier</option>
                                <option value="manager">Manager</option>
                                <option value="administrateur">Administrateur</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="salaire" class="form-label">Salaire (€)</label>
                            <input type="number" step="0.01" class="form-control" id="salaire" name="salaire" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date_embauche" class="form-label">Date d'embauche</label>
                        <input type="date" class="form-control" id="date_embauche" name="date_embauche" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ajouter l'employé</button>
                    <a href="?tab=employes" class="btn btn-outline-secondary">Annuler</a>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($tab_actif === 'modifier' && isset($_GET['id'])): 
            $id_employe = $_GET['id'];
            $employe = $pdo->prepare("SELECT * FROM employes WHERE id = ?");
            $employe->execute([$id_employe]);
            $employe = $employe->fetch();
            
            if ($employe):
        ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Modifier l'Employé</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=modifier">
                    <input type="hidden" name="id" value="<?= $employe['id'] ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($employe['prenom']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($employe['nom']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($employe['email']) ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="serveur" <?= $employe['role'] === 'serveur' ? 'selected' : '' ?>>Serveur</option>
                                <option value="cuisinier" <?= $employe['role'] === 'cuisinier' ? 'selected' : '' ?>>Cuisinier</option>
                                <option value="manager" <?= $employe['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                                <option value="administrateur" <?= $employe['role'] === 'administrateur' ? 'selected' : '' ?>>Administrateur</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="salaire" class="form-label">Salaire (€)</label>
                            <input type="number" step="0.01" class="form-control" id="salaire" name="salaire" value="<?= $employe['salaire'] ?>" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    <a href="?tab=employes" class="btn btn-outline-secondary">Annuler</a>
                </form>
            </div>
        </div>
        <?php endif; endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>