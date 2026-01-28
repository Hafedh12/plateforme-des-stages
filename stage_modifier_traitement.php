<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['user_type'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$stage_id = filter_input(INPUT_POST, 'id_stage', FILTER_VALIDATE_INT);

$titre = trim(filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS));
$domaine = trim(filter_input(INPUT_POST, 'domaine', FILTER_SANITIZE_SPECIAL_CHARS));
$duree = trim(filter_input(INPUT_POST, 'duree', FILTER_SANITIZE_SPECIAL_CHARS));
$description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));

$admin_id_session = $_SESSION['user_id'];

if (!$stage_id || empty($titre) || empty($domaine) || empty($duree) || empty($description)) {
    $_SESSION['modif_erreur'] = "Veuillez remplir tous les champs obligatoires.";
    header('Location: stage_modifier.php?id=' . $stage_id);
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
    
    $sql = "UPDATE stages SET titre = ?, domaine = ?, duree = ?, description = ? WHERE id_stage = ? AND id_admin = ?";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        $titre, 
        $domaine, 
        $duree, 
        $description, 
        $stage_id, 
        $admin_id_session
    ]);

    if ($success && $stmt->rowCount() > 0) {
        $_SESSION['stage_succes'] = "L'offre de stage a été modifiée avec succès : " . htmlspecialchars($titre);
    } elseif ($stmt->rowCount() === 0) {
        $_SESSION['stage_erreur'] = "Aucune modification effectuée (le stage est peut-être introuvable ou vous n'avez pas l'autorisation).";
    } else {
        $_SESSION['stage_erreur'] = "Une erreur inconnue est survenue lors de la modification.";
    }

} catch (\PDOException $e) {
    $_SESSION['stage_erreur'] = "Erreur de base de données : Impossible de modifier l'offre.";
}

header('Location: admin_dashboard.php?page=dashboard');
exit;
?>