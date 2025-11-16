<?php
// traitement_menu.php
require_once 'config.php';
verifier_connexion();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'ajouter':
                $nom = securiser($_POST['nom']);
                $description = securiser($_POST['description']);
                $prix = floatval($_POST['prix']);
                $categorie_id = intval($_POST['categorie_id']);
                $ingredients = securiser($_POST['ingredients']);
                $temps_preparation = intval($_POST['temps_preparation']);
                
                $requete = $pdo->prepare("INSERT INTO plats (nom, description, prix, categorie_id, ingredients, temps_preparation) VALUES (?, ?, ?, ?, ?, ?)");
                $requete->execute([$nom, $description, $prix, $categorie_id, $ingredients, $temps_preparation]);
                
                echo json_encode(['success' => true, 'message' => 'Plat ajouté avec succès']);
                break;
                
            case 'modifier':
                $id = intval($_POST['id']);
                $nom = securiser($_POST['nom']);
                $description = securiser($_POST['description']);
                $prix = floatval($_POST['prix']);
                $categorie_id = intval($_POST['categorie_id']);
                $ingredients = securiser($_POST['ingredients']);
                $temps_preparation = intval($_POST['temps_preparation']);
                $disponible = isset($_POST['disponible']) ? 1 : 0;
                
                $requete = $pdo->prepare("UPDATE plats SET nom = ?, description = ?, prix = ?, categorie_id = ?, ingredients = ?, temps_preparation = ?, disponible = ? WHERE id = ?");
                $requete->execute([$nom, $description, $prix, $categorie_id, $ingredients, $temps_preparation, $disponible, $id]);
                
                echo json_encode(['success' => true, 'message' => 'Plat modifié avec succès']);
                break;
                
            case 'supprimer':
                $id = intval($_POST['id']);
                
                $requete = $pdo->prepare("DELETE FROM plats WHERE id = ?");
                $requete->execute([$id]);
                
                echo json_encode(['success' => true, 'message' => 'Plat supprimé avec succès']);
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