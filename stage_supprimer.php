<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['stage_erreur'] = "ID de stage manquant ou invalide pour la suppression.";
    header('Location: admin_dashboard.php?page=dashboard');
    exit;
}

$stage_id = (int)$_GET['id'];
$admin_id_session = $_SESSION['user_id']; 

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
    
    $sql = "DELETE FROM stages WHERE id_stage = ? AND id_admin = ?";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([$stage_id, $admin_id_session]);

    if ($success && $stmt->rowCount() > 0) {
        $_SESSION['stage_succes'] = "L'offre de stage (ID: {$stage_id}) a été supprimée avec succès.";
    } elseif ($stmt->rowCount() === 0) {
        $_SESSION['stage_erreur'] = "La suppression a échoué. Offre introuvable ou non autorisée.";
    } else {
        $_SESSION['stage_erreur'] = "Une erreur inconnue est survenue lors de la suppression.";
    }

} catch (\PDOException $e) {
    $_SESSION['stage_erreur'] = "Erreur de base de données : Impossible de supprimer l'offre.";
}

header('Location: admin_dashboard.php?page=dashboard');
exit;
?>