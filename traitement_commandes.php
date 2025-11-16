<!-- <?php
// traitement_commandes.php
require_once 'config.php';
verifier_connexion();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'changer_statut':
                $id = intval($_POST['id']);
                $statut = securiser($_POST['statut']);
                
                $requete = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
                $requete->execute([$statut, $id]);
                
                echo json_encode(['success' => true, 'message' => 'Statut de commande modifié avec succès']);
                break;
                
            case 'assigner_employe':
                $id = intval($_POST['id']);
                $employe_id = intval($_POST['employe_id']);
                
                $requete = $pdo->prepare("UPDATE commandes SET employe_id = ? WHERE id = ?");
                $requete->execute([$employe_id, $id]);
                
                echo json_encode(['success' => true, 'message' => 'Employé assigné avec succès']);
                break;
                
            case 'annuler':
                $id = intval($_POST['id']);
                $raison = securiser($_POST['raison']);
                
                $requete = $pdo->prepare("UPDATE commandes SET statut = 'annulee', notes = CONCAT(COALESCE(notes, ''), ?) WHERE id = ?");
                $requete->execute(["\nAnnulation: " . $raison, $id]);
                
                echo json_encode(['success' => true, 'message' => 'Commande annulée avec succès']);
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> -->

<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['client_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$client_id = $_SESSION['client_id'];

try {
    // Générer un numéro de commande unique
    $numero_commande = 'CMD' . date('YmdHis') . rand(100, 999);
    
    // Préparer la liste des plats pour la base de données
    $plats_liste = [];
    foreach ($data['plats'] as $plat) {
        $plats_liste[] = $plat['quantite'] . ' x ' . $plat['nom'];
    }
    $plats_string = implode(', ', $plats_liste);
    
    // Insérer la commande dans la base de données
    $stmt = $pdo->prepare("INSERT INTO commandes_client (client_id, numero_commande, plats, montant_total, statut) VALUES (?, ?, ?, ?, 'en_attente')");
    $stmt->execute([$client_id, $numero_commande, $plats_string, $data['montantTotal']]);
    
    echo json_encode(['success' => true, 'message' => 'Commande enregistrée']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données: ' . $e->getMessage()]);
}

?>