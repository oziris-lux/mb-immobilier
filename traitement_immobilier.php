<?php
require_once "db.php";

// Désactiver l'affichage des erreurs HTML
ini_set('display_errors', 0);
error_reporting(0);

// Toujours définir le header JSON en premier
header('Content-Type: application/json; charset=utf-8');

// Création automatique des dossiers d'upload - CHEMINS CORRIGÉS
function createUploadDirs() {
    // Chemins relatifs depuis le dossier courant
    $uploadBaseDir = "uploads";
    $uploadImmobilierDir = "uploads/immobilier";
    
    $dirs = [$uploadBaseDir, $uploadImmobilierDir];
    
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                return false;
            }
        }
        
        if (!is_writable($dir)) {
            chmod($dir, 0755);
        }
    }
    return true;
}

// Fonction pour envoyer une réponse JSON
function jsonResponse($success, $message = '', $data = null) {
    $response = ['success' => $success];
    if ($message) $response['message'] = $message;
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response);
    exit;
}

try {
    // Vérifier la méthode HTTP
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(false, 'Méthode non autorisée');
    }

    // Vérifier l'action
    if (!isset($_POST['action'])) {
        jsonResponse(false, 'Action non spécifiée');
    }

    $action = $_POST['action'];

    // ACTION: Récupérer toutes les propriétés
    if ($action === 'get_properties') {
        $sql = "SELECT * FROM immobilier ORDER BY date_creation DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        
        $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater les données
        foreach ($properties as &$property) {
            $property['prix'] = floatval($property['prix']);
            $property['surface'] = $property['surface'] ? floatval($property['surface']) : null;
            $property['pieces'] = $property['pieces'] ? intval($property['pieces']) : null;
        }
        
        jsonResponse(true, '', $properties);
    }

    // ACTION: Ajouter une propriété
    if ($action === 'add') {
        // Validation des champs obligatoires
        $requiredFields = ['titre', 'type_bien', 'ville', 'prix'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                jsonResponse(false, "Le champ $field est obligatoire");
            }
        }
        
        // Récupération des données
        $titre = trim($_POST['titre']);
        $type_bien = trim($_POST['type_bien']);
        $ville = trim($_POST['ville']);
        $prix = floatval($_POST['prix']);
        $surface = isset($_POST['surface']) ? floatval($_POST['surface']) : null;
        $pieces = isset($_POST['pieces']) ? intval($_POST['pieces']) : null;
        $statut = trim($_POST['statut']);
        $description = trim($_POST['description'] ?? '');
        
        // Validation
        if ($prix <= 0) jsonResponse(false, "Le prix doit être supérieur à 0");
        if ($surface !== null && $surface <= 0) jsonResponse(false, "La surface doit être supérieure à 0");
        if ($pieces !== null && $pieces <= 0) jsonResponse(false, "Le nombre de pièces doit être supérieur à 0");
        
        // Gestion des photos - CHEMINS CORRIGÉS
        $photos = [];
        if (!empty($_FILES['photos']['name'][0])) {
            createUploadDirs();
            $uploadDir = "uploads/immobilier/"; // Chemin relatif
            
            foreach ($_FILES['photos']['name'] as $key => $name) {
                if ($_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES['photos']['tmp_name'][$key];
                    $fileSize = $_FILES['photos']['size'][$key];
                    $fileType = $_FILES['photos']['type'][$key];
                    
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!in_array($fileType, $allowedTypes)) continue;
                    if ($fileSize > 5 * 1024 * 1024) continue;
                    
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $newName = uniqid("img_") . "." . $ext;
                    $dest = $uploadDir . $newName;
                    
                    if (move_uploaded_file($tmpName, $dest)) {
                        $photos[] = $newName;
                    }
                }
            }
        }
        
        $photosStr = implode("|", $photos);
        
        // Insertion
        $sql = "INSERT INTO immobilier (titre, type_bien, ville, prix, surface, pieces, statut, description, photos) 
                VALUES (:titre, :type_bien, :ville, :prix, :surface, :pieces, :statut, :description, :photos)";
        
        $stmt = $pdo->prepare($sql);
        $params = [
            ":titre" => $titre,
            ":type_bien" => $type_bien,
            ":ville" => $ville,
            ":prix" => $prix,
            ":surface" => $surface,
            ":pieces" => $pieces,
            ":statut" => $statut,
            ":description" => $description,
            ":photos" => $photosStr
        ];
        
        if ($stmt->execute($params)) {
            $lastId = $pdo->lastInsertId();
            jsonResponse(true, "Bien ajouté avec succès ! ID: $lastId");
        } else {
            jsonResponse(false, "Erreur lors de l'ajout du bien");
        }
    }

    // ACTION: Modifier une propriété
    if ($action === 'update') {
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            jsonResponse(false, "ID du bien manquant");
        }
        
        $id = intval($_POST['id']);
        
        // Récupération des données
        $titre = trim($_POST['titre']);
        $type_bien = trim($_POST['type_bien']);
        $ville = trim($_POST['ville']);
        $prix = floatval($_POST['prix']);
        $surface = isset($_POST['surface']) ? floatval($_POST['surface']) : null;
        $pieces = isset($_POST['pieces']) ? intval($_POST['pieces']) : null;
        $statut = trim($_POST['statut']);
        $description = trim($_POST['description'] ?? '');
        
        // Gestion des photos - CHEMINS CORRIGÉS
        $newPhotos = [];
        if (!empty($_FILES['photos']['name'][0])) {
            createUploadDirs();
            $uploadDir = "uploads/immobilier/"; // Chemin relatif
            
            foreach ($_FILES['photos']['name'] as $key => $name) {
                if ($_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES['photos']['tmp_name'][$key];
                    $fileSize = $_FILES['photos']['size'][$key];
                    $fileType = $_FILES['photos']['type'][$key];
                    
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!in_array($fileType, $allowedTypes)) continue;
                    if ($fileSize > 5 * 1024 * 1024) continue;
                    
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $newName = uniqid("img_") . "." . $ext;
                    $dest = $uploadDir . $newName;
                    
                    if (move_uploaded_file($tmpName, $dest)) {
                        $newPhotos[] = $newName;
                    }
                }
            }
        }
        
        // Si nouvelles photos, les utiliser, sinon garder les anciennes
        if (!empty($newPhotos)) {
            $photosStr = implode("|", $newPhotos);
        } else {
            // Récupérer les photos existantes
            $existingSql = "SELECT photos FROM immobilier WHERE id = :id";
            $existingStmt = $pdo->prepare($existingSql);
            $existingStmt->execute([':id' => $id]);
            $existing = $existingStmt->fetch(PDO::FETCH_ASSOC);
            $photosStr = $existing['photos'] ?? '';
        }
        
        // Mise à jour
        $sql = "UPDATE immobilier SET 
                titre = :titre, 
                type_bien = :type_bien, 
                ville = :ville, 
                prix = :prix, 
                surface = :surface, 
                pieces = :pieces, 
                statut = :statut, 
                description = :description, 
                photos = :photos 
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $params = [
            ":titre" => $titre,
            ":type_bien" => $type_bien,
            ":ville" => $ville,
            ":prix" => $prix,
            ":surface" => $surface,
            ":pieces" => $pieces,
            ":statut" => $statut,
            ":description" => $description,
            ":photos" => $photosStr,
            ":id" => $id
        ];
        
        if ($stmt->execute($params)) {
            jsonResponse(true, "Bien modifié avec succès !");
        } else {
            jsonResponse(false, "Erreur lors de la modification du bien");
        }
    }

    // ACTION: Supprimer une propriété
    if ($action === 'delete') {
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            jsonResponse(false, "ID du bien manquant");
        }
        
        $id = intval($_POST['id']);
        
        // Supprimer le bien
        $sql = "DELETE FROM immobilier WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([':id' => $id])) {
            jsonResponse(true, "Bien supprimé avec succès !");
        } else {
            jsonResponse(false, "Erreur lors de la suppression du bien");
        }
    }

    // Action non reconnue
    jsonResponse(false, "Action non reconnue: $action");

} catch (Exception $e) {
    jsonResponse(false, "Erreur serveur: " . $e->getMessage());
}