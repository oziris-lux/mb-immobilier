<?php
// traitement.php - Traitement du formulaire d'inscription
require_once "db.php";

// Vérification de la connexion BDD (debug)
if (!isset($pdo)) {
    die("Erreur : La connexion PDO n'est pas disponible depuis db.php");
}

// Fonction getPost si elle n'existe pas
if (!function_exists('getPost')) {
    function getPost($key, $required = true) {
        if (isset($_POST[$key])) {
            $value = trim($_POST[$key]);
            return empty($value) && $required ? null : $value;
        }
        return $required ? null : '';
    }
}

// Vérifier la méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: inscription.php?error=" . urlencode("Méthode non autorisée"));
    exit;
}

// Vérifier que le formulaire a été soumis
if (!isset($_POST['ok'])) {
    header("Location: inscription.php?error=" . urlencode("Formulaire non soumis correctement"));
    exit;
}

// Récupération des données du formulaire
$nom = getPost('nom', false);
$prenoms = getPost('prenoms', false);
$naissance = getPost('naissance', false);
$nationalite = getPost('nationalite');
$piece = getPost('piece');
$profession = getPost('profession');
$employeur = getPost('employeur');
$contactEmployeur = getPost('contactEmployeur');
$situation = getPost('situation');
$telephone = getPost('telephone', false);
$email = getPost('email');
$residence = getPost('residence');
$exBailleur = getPost('exBailleur');
$conjoint = getPost('conjoint');
$contactConjoint = getPost('contactConjoint');
$contact1Nom = getPost('contact1Nom');
$contact1Tel = getPost('contact1Tel');
$contact1Filiation = getPost('contact1Filiation');
$contact2Nom = getPost('contact2Nom');
$contact2Tel = getPost('contact2Tel');
$contact2Filiation = getPost('contact2Filiation');
$commune = getPost('commune');
$quartier = getPost('quartier');
$logementType = isset($_POST['logementType']) ? $_POST['logementType'] : array();
$budget = getPost('budget');
$occupants = getPost('occupants');
$date_inscription = date('Y-m-d H:i:s');
$signature = getPost('signature', false);
$statut = 'en_cours';

// Validation des champs obligatoires
if (!$nom || !$prenoms || !$naissance || !$telephone || !$signature) {
    header("Location: inscription.php?error=" . urlencode("Les champs Nom, Prénoms, Date de naissance, Téléphone et Signature sont obligatoires"));
    exit;
}

// Validation email si fourni
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: inscription.php?error=" . urlencode("L'adresse email n'est pas valide"));
    exit;
}

// Traitement du type de logement (conversion array vers string)
$logementTypeStr = '';
if (is_array($logementType)) {
    $logementTypeStr = implode(', ', array_map('htmlspecialchars', $logementType));
} elseif ($logementType) {
    $logementTypeStr = htmlspecialchars($logementType);
}

try {
    // Requête d'insertion
    $sql = "INSERT INTO users
        (nom, prenoms, naissance, nationalite, piece, profession, employeur, contactEmployeur, situation,
        telephone, email, residence, exBailleur, conjoint, contactConjoint,
        contact1Nom, contact1Tel, contact1Filiation, contact2Nom, contact2Tel, contact2Filiation,
        commune, quartier, logementType, budget, occupants, date_inscription, signature, statut)
        VALUES
        (:nom, :prenoms, :naissance, :nationalite, :piece, :profession, :employeur, :contactEmployeur, :situation,
        :telephone, :email, :residence, :exBailleur, :conjoint, :contactConjoint,
        :contact1Nom, :contact1Tel, :contact1Filiation, :contact2Nom, :contact2Tel, :contact2Filiation,
        :commune, :quartier, :logementType, :budget, :occupants, :date_inscription, :signature, :statut)";

    $stmt = $pdo->prepare($sql);
    
    // Exécution de la requête avec les paramètres
    $result = $stmt->execute([
        ':nom' => $nom,
        ':prenoms' => $prenoms,
        ':naissance' => $naissance,
        ':nationalite' => $nationalite,
        ':piece' => $piece,
        ':profession' => $profession,
        ':employeur' => $employeur,
        ':contactEmployeur' => $contactEmployeur,
        ':situation' => $situation,
        ':telephone' => $telephone,
        ':email' => $email,
        ':residence' => $residence,
        ':exBailleur' => $exBailleur,
        ':conjoint' => $conjoint,
        ':contactConjoint' => $contactConjoint,
        ':contact1Nom' => $contact1Nom,
        ':contact1Tel' => $contact1Tel,
        ':contact1Filiation' => $contact1Filiation,
        ':contact2Nom' => $contact2Nom,
        ':contact2Tel' => $contact2Tel,
        ':contact2Filiation' => $contact2Filiation,
        ':commune' => $commune,
        ':quartier' => $quartier,
        ':logementType' => $logementTypeStr,
        ':budget' => $budget,
        ':occupants' => $occupants,
        ':date_inscription' => $date_inscription,
        ':signature' => $signature,
        ':statut' => $statut
    ]);

    if ($result) {
        // Récupérer l'ID du nouvel utilisateur
        $userId = $pdo->lastInsertId();
        
        // Redirection vers config.php avec l'ID
        header("Location: config.php?user_id=" . $userId . "&success=1");
        exit;
    } else {
        throw new Exception("Échec de l'insertion en base de données");
    }

} catch (Exception $e) {
    // Log de l'erreur pour le développeur
    error_log("Erreur insertion utilisateur : " . $e->getMessage());
    
    // Redirection vers le formulaire avec message d'erreur
    header("Location: inscription.php?error=" . urlencode("Erreur lors de l'enregistrement : " . $e->getMessage()));
    exit;
}
?>