
<?php
$host = "db";
$dbname = "mb_immobilier";  
$username = "root";        
$password = "secret";            

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}
?>
