<?php
// dashboard_admin.php - Version améliorée
session_start();
require_once 'config.php';
verifier_connexion();

// Récupération des statistiques pour le tableau de bord
$stats = [];
$requete = $pdo->query("SELECT COUNT(*) as total FROM commandes WHERE DATE(date_commande) = CURDATE()");
$stats['commandes_aujourdhui'] = $requete->fetch()['total'];

$requete = $pdo->query("SELECT COUNT(*) as total FROM commandes WHERE statut = 'en_attente' OR statut = 'en_preparation'");
$stats['commandes_encours'] = $requete->fetch()['total'];

$requete = $pdo->query("SELECT SUM(montant_total) as total FROM commandes WHERE DATE(date_commande) = CURDATE()");
$stats['chiffre_affaire'] = $requete->fetch()['total'] ?? 0;

$requete = $pdo->query("SELECT COUNT(*) as total FROM employes WHERE actif = 1");
$stats['employes_actifs'] = $requete->fetch()['total'];

// Récupération des commandes récentes
$requete = $pdo->query("SELECT c.*, e.nom as employe_nom, e.prenom as employe_prenom 
                        FROM commandes c 
                        LEFT JOIN employes e ON c.employe_id = e.id 
                        ORDER BY c.date_commande DESC 
                        LIMIT 5");
$commandes_recentes = $requete->fetchAll();

// Récupération des alertes de stock
$requete = $pdo->query("SELECT * FROM stocks WHERE quantite <= seuil_alerte");
$alertes_stock = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Le Gourmet Français</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">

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
                    <a class="nav-link active" href="#">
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
            <h1 class="h2 mb-0">Tableau de bord</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <div class="btn-group me-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary">Aujourd'hui</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Semaine</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Mois</button>
                </div>
                <button class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download me-1"></i> Exporter
                </button>
            </div>
        </div>

        <!-- Alertes -->
        <?php if (count($alertes_stock) > 0): ?>
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.5rem;"></i>
                <div>
                    <h4 class="alert-heading mb-1">Alertes Stock</h4>
                    <p class="mb-0">Certains ingrédients sont en dessous du seuil d'alerte:</p>
                </div>
            </div>
            <hr>
            <ul class="mb-0">
                <?php foreach ($alertes_stock as $alerte): ?>
                <li><strong><?= htmlspecialchars($alerte['ingredient']) ?>:</strong> <?= $alerte['quantite'] ?> <?= $alerte['unite_mesure'] ?> (seuil: <?= $alerte['seuil_alerte'] ?> <?= $alerte['unite_mesure'] ?>)</li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 bg-white stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">Commandes Aujourd'hui</h6>
                                <h3 class="card-text text-dark"><?= $stats['commandes_aujourdhui'] ?></h3>
                            </div>
                            <div class="text-primary">
                                <i class="bi bi-cart3"></i>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> 12% depuis hier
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
                                <h6 class="card-title text-muted">Commandes en Cours</h6>
                                <h3 class="card-text text-dark"><?= $stats['commandes_encours'] ?></h3>
                            </div>
                            <div class="text-info">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-danger">
                                <i class="bi bi-arrow-down"></i> 3% depuis hier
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
                                <h6 class="card-title text-muted">Chiffre d'Affaires</h6>
                                <h3 class="card-text text-dark"><?= number_format($stats['chiffre_affaire'], 2) ?> €</h3>
                            </div>
                            <div class="text-success">
                                <i class="bi bi-currency-euro"></i>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> 8% depuis hier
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
                                <h6 class="card-title text-muted">Employés Actifs</h6>
                                <h3 class="card-text text-dark"><?= $stats['employes_actifs'] ?></h3>
                            </div>
                            <div class="text-warning">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> 2 nouveaux cette semaine
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Commandes récentes -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Commandes Récentes</h5>
                        <a href="suivi_commandes.php" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Montant</th>
                                        <th>Serveur</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($commandes_recentes as $commande): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($commande['numero_commande']) ?></strong></td>
                                        <td><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                                        <td>
                                            <?php 
                                            $badge_class = [
                                                'en_attente' => 'warning',
                                                'confirmee' => 'info',
                                                'en_preparation' => 'primary',
                                                'pret' => 'success',
                                                'servie' => 'secondary',
                                                'annulee' => 'danger'
                                            ][$commande['statut']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $badge_class ?>">
                                                <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
                                            </span>
                                        </td>
                                        <td><strong><?= number_format($commande['montant_total'], 2) ?> €</strong></td>
                                        <td>
                                            <?php if ($commande['employe_nom']): ?>
                                            <?= htmlspecialchars($commande['employe_prenom'] . ' ' . $commande['employe_nom']) ?>
                                            <?php else: ?>
                                            <em class="text-muted">Non assigné</em>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i>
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

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Actions Rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="gestion_menu.php?action=ajouter" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                                <i class="bi bi-plus-circle me-2"></i> Ajouter un Plat
                            </a>
                            <a href="gestion_personnel.php?action=ajouter" class="btn btn-outline-success d-flex align-items-center justify-content-center">
                                <i class="bi bi-person-plus me-2"></i> Ajouter un Employé
                            </a>
                            <a href="gestion_stock.php" class="btn btn-outline-info d-flex align-items-center justify-content-center">
                                <i class="bi bi-clipboard-data me-2"></i> Voir le Stock
                            </a>
                            <a href="configuration.php" class="btn btn-outline-warning d-flex align-items-center justify-content-center">
                                <i class="bi bi-gear me-2"></i> Paramètres
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Statut du Restaurant</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Vérifier si le restaurant est ouvert
                        $horaires = json_decode($pdo->query("SELECT valeur FROM parametres WHERE nom_parametre = 'horaires_ouverture'")->fetch()['valeur'], true);
                        $jour_actuel = strtolower(date('l'));
                        $heure_actuelle = date('H:i');
                        $est_ouvert = false;
                        
                        if (isset($horaires[$jour_actuel])) {
                            $creneaux = explode(',', $horaires[$jour_actuel]);
                            foreach ($creneaux as $creneau) {
                                list($ouverture, $fermeture) = explode('-', trim($creneau));
                                if ($heure_actuelle >= $ouverture && $heure_actuelle <= $fermeture) {
                                    $est_ouvert = true;
                                    break;
                                }
                            }
                        }
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>Status:</span>
                            <span class="badge bg-<?= $est_ouvert ? 'success' : 'danger' ?>">
                                <?= $est_ouvert ? 'OUVERT' : 'FERMÉ' ?>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Horaires aujourd'hui:</small>
                            <p class="mb-0"><?= isset($horaires[$jour_actuel]) ? $horaires[$jour_actuel] : 'Fermé' ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton de chat flottant -->
    <a href="#" class="chat-button pulse" data-bs-toggle="modal" data-bs-target="#chatModal">
        <i class="bi bi-chat-dots"></i>
        <span class="chat-notification">3</span>
    </a>

    <!-- Modal pour le chat -->
    <div class="modal fade" id="chatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Messagerie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="chat-container" style="height: 300px; overflow-y: auto;">
                        <!-- Messages du chat -->
                        <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Jean Dupont</h6>
                                    <small class="text-muted">En ligne</small>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Voir le profil</a></li>
                                    <li><a class="dropdown-item" href="#">Marquer comme important</a></li>
                                    <li><a class="dropdown-item" href="#">Archiver</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="chat-messages p-2">
                            <div class="message received mb-2">
                                <div class="message-content bg-light p-3 rounded">
                                    <p class="mb-0">Bonjour, j'aimerais savoir si ma réservation pour ce soir est confirmée ?</p>
                                    <small class="text-muted">10:24</small>
                                </div>
                            </div>
                            
                            <div class="message sent mb-2 text-end">
                                <div class="message-content bg-primary text-white p-3 rounded">
                                    <p class="mb-0">Oui, tout est confirmé pour 20h. Nous avons hâte de vous accueillir !</p>
                                    <small class="text-white-50">10:26</small>
                                </div>
                            </div>
                            
                            <div class="message received mb-2">
                                <div class="message-content bg-light p-3 rounded">
                                    <p class="mb-0">Parfait, merci beaucoup !</p>
                                    <small class="text-muted">10:27</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="chat-input mt-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Tapez votre message...">
                            <button class="btn btn-primary" type="button">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Script pour le chat
        document.getElementById('chatModal').addEventListener('shown.bs.modal', function () {
            const chatContainer = this.querySelector('.chat-container');
            chatContainer.scrollTop = chatContainer.scrollHeight;
        });
    </script>
</body>
</html>