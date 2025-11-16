<?php
// traitement_config.php
require_once 'config.php';
verifier_connexion();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'modifier_parametre':
                $nom = securiser($_POST['nom']);
                $valeur = securiser($_POST['valeur']);
                
                $requete = $pdo->prepare("UPDATE parametres SET valeur = ? WHERE nom_parametre = ?");
                $requete->execute([$valeur, $nom]);
                
                echo json_encode(['success' => true, 'message' => 'Paramètre modifié avec succès']);
                break;
                
            case 'modifier_horaires':
                $horaires = $_POST['horaires'];
                
                // Convertir en JSON
                $horaires_json = json_encode($horaires);
                
                $requete = $pdo->prepare("UPDATE parametres SET valeur = ? WHERE nom_parametre = 'horaires_ouverture'");
                $requete->execute([$horaires_json]);
                
                echo json_encode(['success' => true, 'message' => 'Horaires modifiés avec succès']);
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