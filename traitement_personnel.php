<?php
// traitement_personnel.php
require_once 'config.php';
verifier_connexion();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'ajouter':
                $nom = securiser($_POST['nom']);
                $prenom = securiser($_POST['prenom']);
                $email = securiser($_POST['email']);
                $role = securiser($_POST['role']);
                $date_embauche = securiser($_POST['date_embauche']);
                $salaire = floatval($_POST['salaire']);
                
                // Mot de passe par défaut (à changer par l'employé)
                $mot_de_passe = password_hash('password123', PASSWORD_DEFAULT);
                
                $requete = $pdo->prepare("INSERT INTO employes (nom, prenom, email, mot_de_passe, role, date_embauche, salaire) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $requete->execute([$nom, $prenom, $email, $mot_de_passe, $role, $date_embauche, $salaire]);
                
                echo json_encode(['success' => true, 'message' => 'Employé ajouté avec succès']);
                break;
                
            case 'modifier':
                $id = intval($_POST['id']);
                $nom = securiser($_POST['nom']);
                $prenom = securiser($_POST['prenom']);
                $email = securiser($_POST['email']);
                $role = securiser($_POST['role']);
                $date_embauche = securiser($_POST['date_embauche']);
                $salaire = floatval($_POST['salaire']);
                $actif = isset($_POST['actif']) ? 1 : 0;
                
                $requete = $pdo->prepare("UPDATE employes SET nom = ?, prenom = ?, email = ?, role = ?, date_embauche = ?, salaire = ?, actif = ? WHERE id = ?");
                $requete->execute([$nom, $prenom, $email, $role, $date_embauche, $salaire, $actif, $id]);
                
                echo json_encode(['success' => true, 'message' => 'Employé modifié avec succès']);
                break;
                
            case 'supprimer':
                $id = intval($_POST['id']);
                
                $requete = $pdo->prepare("DELETE FROM employes WHERE id = ?");
                $requete->execute([$id]);
                
                echo json_encode(['success' => true, 'message' => 'Employé supprimé avec succès']);
                break;
                
            case 'modifier_horaire':
                $employe_id = intval($_POST['employe_id']);
                $jour_semaine = securiser($_POST['jour_semaine']);
                $heure_debut = securiser($_POST['heure_debut']);
                $heure_fin = securiser($_POST['heure_fin']);
                
                // Vérifier si l'horaire existe déjà
                $requete = $pdo->prepare("SELECT id FROM horaires_employes WHERE employe_id = ? AND jour_semaine = ?");
                $requete->execute([$employe_id, $jour_semaine]);
                
                if ($requete->rowCount() > 0) {
                    // Mettre à jour l'horaire existant
                    $requete = $pdo->prepare("UPDATE horaires_employes SET heure_debut = ?, heure_fin = ? WHERE employe_id = ? AND jour_semaine = ?");
                    $requete->execute([$heure_debut, $heure_fin, $employe_id, $jour_semaine]);
                } else {
                    // Ajouter un nouvel horaire
                    $requete = $pdo->prepare("INSERT INTO horaires_employes (employe_id, jour_semaine, heure_debut, heure_fin) VALUES (?, ?, ?, ?)");
                    $requete->execute([$employe_id, $jour_semaine, $heure_debut, $heure_fin]);
                }
                
                echo json_encode(['success' => true, 'message' => 'Horaire modifié avec succès']);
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