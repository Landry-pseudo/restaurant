<?php
// traitement_stock.php
require_once 'config.php';
verifier_connexion();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'ajouter':
                $ingredient = securiser($_POST['ingredient']);
                $quantite = floatval($_POST['quantite']);
                $unite_mesure = securiser($_POST['unite_mesure']);
                $seuil_alerte = floatval($_POST['seuil_alerte']);
                
                $requete = $pdo->prepare("INSERT INTO stocks (ingredient, quantite, unite_mesure, seuil_alerte) VALUES (?, ?, ?, ?)");
                $requete->execute([$ingredient, $quantite, $unite_mesure, $seuil_alerte]);
                
                echo json_encode(['success' => true, 'message' => 'Ingrédient ajouté avec succès']);
                break;
                
            case 'modifier':
                $id = intval($_POST['id']);
                $ingredient = securiser($_POST['ingredient']);
                $quantite = floatval($_POST['quantite']);
                $unite_mesure = securiser($_POST['unite_mesure']);
                $seuil_alerte = floatval($_POST['seuil_alerte']);
                
                $requete = $pdo->prepare("UPDATE stocks SET ingredient = ?, quantite = ?, unite_mesure = ?, seuil_alerte = ? WHERE id = ?");
                $requete->execute([$ingredient, $quantite, $unite_mesure, $seuil_alerte, $id]);
                
                echo json_encode(['success' => true, 'message' => 'Ingrédient modifié avec succès']);
                break;
                
            case 'supprimer':
                $id = intval($_POST['id']);
                
                $requete = $pdo->prepare("DELETE FROM stocks WHERE id = ?");
                $requete->execute([$id]);
                
                echo json_encode(['success' => true, 'message' => 'Ingrédient supprimé avec succès']);
                break;
                
            case 'ajuster':
                $id = intval($_POST['id']);
                $quantite = floatval($_POST['quantite']);
                $raison = securiser($_POST['raison']);
                
                // Mettre à jour le stock
                $requete = $pdo->prepare("UPDATE stocks SET quantite = ? WHERE id = ?");
                $requete->execute([$quantite, $id]);
                
                // Enregistrer le mouvement
                $requete = $pdo->prepare("INSERT INTO mouvements_stock (stock_id, type_mouvement, quantite, raison, employe_id) VALUES (?, 'ajustement', ?, ?, ?)");
                $requete->execute([$id, $quantite, $raison, $_SESSION['admin_id']]);
                
                echo json_encode(['success' => true, 'message' => 'Stock ajusté avec succès']);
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
?>