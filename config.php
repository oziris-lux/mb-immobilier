<?php
require_once "db.php";

$message = '';
$error = '';
$user = null;

// Gestion des messages d'erreur depuis traitement.php
if (isset($_GET['error'])) {
    $error = "Erreur : " . htmlspecialchars($_GET['error']);
}

// Gestion du succès
if (isset($_GET['success'])) {
    $message = "Inscription réussie avec succès !";
}
        
// Gestion des actions (changer statut, supprimer)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        
        if ($_POST['action'] === 'change_status') {
            $new_status = ($_POST['status'] === 'en_cours') ? 'traite' : 'en_cours';
            
            try {
                $stmt = $pdo->prepare("UPDATE users SET statut = :status WHERE id = :id");
                $stmt->execute(array(':status' => $new_status, ':id' => $id));
                $message = "Statut mis à jour avec succès !";
            } catch (Exception $e) {
                $error = "Erreur lors de la mise à jour : " . $e->getMessage();
            }
        }
        
        if ($_POST['action'] === 'delete') {
            try {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
                $stmt->execute(array(':id' => $id));
                $message = "Client supprimé avec succès !";
            } catch (Exception $e) {
                $error = "Erreur lors de la suppression : " . $e->getMessage();
            }
        }
    }
}

// Si un user_id est fourni, récupérer les données de cet utilisateur
if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
    $userId = (int)$_GET['user_id'];
    
    try {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(':id' => $userId));
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            $error = "Utilisateur introuvable avec l'ID : " . $userId;
        }
        
    } catch (Exception $e) {
        error_log("Erreur récupération utilisateur: " . $e->getMessage());
        $error = "Erreur lors du chargement des données : " . $e->getMessage();
    }
}

// Récupération de tous les clients pour la liste
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques
    $total_clients = count($clients);
    $en_cours = 0;
    $traites = 0;
    foreach ($clients as $c) {
        if (!isset($c['statut']) || $c['statut'] === 'en_cours') {
            $en_cours++;
        } elseif ($c['statut'] === 'traite') {
            $traites++;
        }
    }
    
} catch (Exception $e) {
    $error = "Erreur lors du chargement : " . $e->getMessage();
    $clients = array();
    $total_clients = $en_cours = $traites = 0;
}

$title = "MB IMMOBILIER - Configuration";

// Si on a un utilisateur spécifique, afficher ses détails
$showUserDetails = ($user !== null);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="navar.css">
    <link rel="stylesheet" href="config.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .user-details {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .user-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .user-info-grid {
            display: block;
            padding: 30px;
        }
        
        .info-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid #2575fc;
            margin-bottom: 20px;
        }
        
        .info-section h4 {
            margin: 0 0 15px 0;
            color: #333;
            font-size: 1.2em;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 8px;
        }
        
        .detail-item {
            margin-bottom: 12px;
            overflow: hidden;
        }
        
        .detail-label {
            font-weight: bold;
            color: #555;
            width: 40%;
            float: left;
        }
        
        .detail-value {
            color: #333;
            width: 60%;
            float: right;
            text-align: right;
        }
        
        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'?>
    
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-cog"></i>
                <?php if ($showUserDetails) {
                    echo 'Détails de l\'Inscription';
                } else {
                    echo 'Gestion des Clients Locataires';
                } ?>
            </h1>
            <p>
                <?php if ($showUserDetails) {
                    echo 'Informations détaillées du client';
                } else {
                    echo 'Suivi des demandes et gestion des statuts';
                } ?> - MB IMMOBILIER
            </p>
        </div>
        
        <div class="content">
            <?php if (!empty($message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $message; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($showUserDetails): ?>
                <!-- Affichage détaillé d'un utilisateur spécifique -->
                <div class="user-details">
                    <div class="user-header">
                        <div style="font-size: 3em; margin-bottom: 15px;">✅</div>
                        <h1>Inscription Réussie !</h1>
                        <p>Votre demande a été enregistrée avec succès</p>
                        <p><strong>ID de référence : #<?php echo str_pad($user['id'], 6, '0', STR_PAD_LEFT); ?></strong></p>
                    </div>
                    
                    <div class="user-info-grid">
                        <!-- Informations personnelles -->
                        <div class="info-section">
                            <h4><i class="fas fa-id-card"></i> Informations Personnelles</h4>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Nom :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['nom']) && !empty($user['nom'])) {
                                        echo htmlspecialchars($user['nom']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Prénoms :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['prenoms']) && !empty($user['prenoms'])) {
                                        echo htmlspecialchars($user['prenoms']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Naissance :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['naissance']) && !empty($user['naissance'])) {
                                        echo htmlspecialchars($user['naissance']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Nationalité :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['nationalite']) && !empty($user['nationalite'])) {
                                        echo htmlspecialchars($user['nationalite']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">N° Pièce :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['piece']) && !empty($user['piece'])) {
                                        echo htmlspecialchars($user['piece']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Contact -->
                        <div class="info-section">
                            <h4><i class="fas fa-phone"></i> Contact</h4>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Téléphone :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['telephone']) && !empty($user['telephone'])) {
                                        echo htmlspecialchars($user['telephone']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Email :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['email']) && !empty($user['email'])) {
                                        echo htmlspecialchars($user['email']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Résidence :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['residence']) && !empty($user['residence'])) {
                                        echo htmlspecialchars($user['residence']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Situation :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['situation']) && !empty($user['situation'])) {
                                        echo htmlspecialchars($user['situation']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Profession -->
                        <div class="info-section">
                            <h4><i class="fas fa-briefcase"></i> Profession</h4>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Métier :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['profession']) && !empty($user['profession'])) {
                                        echo htmlspecialchars($user['profession']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Employeur :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['employeur']) && !empty($user['employeur'])) {
                                        echo htmlspecialchars($user['employeur']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Contact employeur :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['contactEmployeur']) && !empty($user['contactEmployeur'])) {
                                        echo htmlspecialchars($user['contactEmployeur']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Logement -->
                        <div class="info-section">
                            <h4><i class="fas fa-home"></i> Logement Recherché</h4>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Commune :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['commune']) && !empty($user['commune'])) {
                                        echo htmlspecialchars($user['commune']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Quartier :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['quartier']) && !empty($user['quartier'])) {
                                        echo htmlspecialchars($user['quartier']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Types :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['logementType']) && !empty($user['logementType'])) {
                                        echo htmlspecialchars($user['logementType']);
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Budget :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['budget']) && !empty($user['budget']) && is_numeric($user['budget'])) {
                                        echo number_format($user['budget']) . ' FCFA';
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="detail-item clearfix">
                                <span class="detail-label">Occupants :</span>
                                <span class="detail-value">
                                    <?php 
                                    if (isset($user['occupants']) && !empty($user['occupants'])) {
                                        echo $user['occupants'] . ' personne(s)';
                                    } else {
                                        echo 'Non renseigné';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div style="text-align: center; padding: 20px; background: #f8f9fa; border-top: 1px solid #dee2e6;">
                        <a href="inscription.php" class="btn btn-secondary">Nouvelle Inscription</a>
                        <a href="config.php" class="btn btn-primary">Voir tous les clients</a>
                        <button onclick="window.print()" class="btn btn-success">Imprimer</button>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Liste de tous les clients (code existant adapté PHP 5) -->
                <div class="stats-grid">
                    <div class="stat-card total">
                        <div class="stat-number"><?php echo $total_clients; ?></div>
                        <div class="stat-label"><i class="fas fa-users"></i> Total Clients</div>
                    </div>
                    <div class="stat-card en-cours">
                        <div class="stat-number"><?php echo $en_cours; ?></div>
                        <div class="stat-label"><i class="fas fa-clock"></i> En Cours</div>
                    </div>
                    <div class="stat-card traites">
                        <div class="stat-number"><?php echo $traites; ?></div>
                        <div class="stat-label"><i class="fas fa-check"></i> Traités</div>
                    </div>
                </div>
                
                <div class="actions">
                    <a href="inscription.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle Inscription
                    </a>
                    <button onclick="window.location.reload()" class="btn btn-secondary">
                        <i class="fas fa-sync-alt"></i> Actualiser
                    </button>
                </div>
                
                <div class="clients-grid">
                    <?php if (empty($clients)): ?>
                        <div class="empty-state">
                            <i class="fas fa-users-slash"></i>
                            <h3>Aucun client trouvé</h3>
                            <p>Aucune inscription n'a été enregistrée pour le moment.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($clients as $index => $client): ?>
                            <?php 
                            $statut = isset($client['statut']) ? $client['statut'] : 'en_cours';
                            $statut_classe = ($statut === 'traite') ? 'traite' : 'en_cours';
                            $statut_texte = ($statut === 'traite') ? 'Traité' : 'En Cours';
                            $statut_icone = ($statut === 'traite') ? 'check-circle' : 'clock';
                            ?>
                            
                            <div class="client-card <?php echo $statut_classe; ?>">
                                <div class="client-number">N° <?php echo $index + 1; ?></div>
                                
                                <div class="status-badge <?php echo $statut_classe; ?>">
                                    <i class="fas fa-<?php echo $statut_icone; ?>"></i>
                                    <?php echo $statut_texte; ?>
                                </div>
                                
                                <div class="client-header">
                                    <div class="client-name">
                                        <i class="fas fa-user-circle"></i>
                                        <?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenoms']); ?>
                                    </div>
                                    <div class="client-contact">
                                        <i class="fas fa-phone"></i> <?php echo htmlspecialchars($client['telephone']); ?>
                                        <?php if (!empty($client['email'])): ?>
                                            <br><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($client['email']); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="client-details">
                                    <div class="detail-section">
                                        <h4><i class="fas fa-briefcase"></i> Profession</h4>
                                        <div class="detail-item">
                                            <span class="detail-label">Métier :</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($client['profession']); ?></span>
                                        </div>
                                        <?php if (!empty($client['budget']) && is_numeric($client['budget'])): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Budget :</span>
                                            <span class="detail-value"><?php echo number_format($client['budget']); ?> FCFA</span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="client-actions">
                                    <a href="config.php?user_id=<?php echo $client['id']; ?>" class="action-btn">
                                        <i class="fas fa-eye"></i> Voir détails
                                    </a>
                                    
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="change_status">
                                        <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                                        <input type="hidden" name="status" value="<?php echo $statut; ?>">
                                        <button type="submit" class="action-btn toggle-status">
                                            <i class="fas fa-exchange-alt"></i>
                                            <?php if ($statut === 'traite') {
                                                echo 'Remettre en cours';
                                            } else {
                                                echo 'Marquer comme traité';
                                            } ?>
                                        </button>
                                    </form>
                                    
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer définitivement ce client ?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                                        <button type="submit" class="action-btn delete-btn">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>