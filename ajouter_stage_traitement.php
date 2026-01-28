<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['user_type'] !== 'admin') {
    $_SESSION['admin_erreur'] = "Accès non autorisé. Vous devez être connecté en tant qu'administrateur.";
    header('Location: index.php');
    exit;
}

$host = 'localhost';
$db  = 'tanitstage'; 
$user = 'root'; 
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES  => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     $_SESSION['stage_erreur'] = "Erreur de connexion serveur: Problème BDD.";
     header('Location: admin_dashboard.php?page=ajouter_stage');
     exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $titre = htmlspecialchars(trim($_POST['titre'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $domaine = htmlspecialchars(trim($_POST['domaine'] ?? ''));
    $duree = htmlspecialchars(trim($_POST['duree'] ?? ''));
    
    if (empty($titre) || empty($description) || empty($domaine) || empty($duree)) {
        
        

        $_SESSION['stage_erreur'] = "Veuillez remplir tous les champs obligatoires (*).";
        header('Location: admin_dashboard.php?page=ajouter_stage');
        exit;
    }
    
    $id_admin = $_SESSION['user_id'];
    $date_publication = date('Y-m-d H:i:s'); 

    try {
        $sql = "INSERT INTO stages (
                         id_admin, 
                         titre, 
                         description, 
                         domaine, 
                         duree, 
                         date_publication
                     ) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            $id_admin, 
            $titre, 
            $description, 
            $domaine, 
            $duree, 
            $date_publication
        ]);
        
        $_SESSION['stage_succes'] = "L'offre de stage '{$titre}' a été ajoutée avec succès et publiée.";
        
        header('Location: admin_dashboard.php?page=dashboard');
        exit;

    } catch (\PDOException $e) {
        $_SESSION['stage_erreur'] = "Erreur BDD : La connexion est établie mais l'insertion a échoué. Détails : " . $e->getMessage();
        header('Location: admin_dashboard.php?page=ajouter_stage');
        exit;
    }
} else {
    header('Location: admin_dashboard.php');
    exit;
}
?>