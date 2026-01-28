<?php
session_start();
require 'mailer_config.php'; 

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'candidat' || $_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: index.php');
    exit;
}

$stage_id = filter_input(INPUT_GET, 'stage_id', FILTER_VALIDATE_INT);
$candidat_id = $_SESSION['user_id'];
$candidat_prenom = $_SESSION['user_prenom'] ?? 'Candidat'; 
$candidat_email = $_SESSION['user_email'] ?? null; 

if (!$stage_id) {
    $_SESSION['stage_erreur'] = "ID de stage manquant ou invalide pour la candidature.";
    header('Location: candidat_dashboard.php?page=offres');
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
    
    $stmt_stage = $pdo->prepare('SELECT titre FROM stages WHERE id_stage = ?');
    $stmt_stage->execute([$stage_id]);
    $stage_info = $stmt_stage->fetch();
    $stage_titre = $stage_info['titre'] ?? 'Offre de stage inconnue';
    
    if (!$candidat_email) {
        $stmt_email = $pdo->prepare('SELECT email FROM candidats WHERE id_candidat = ?');
        $stmt_email->execute([$candidat_id]);
        if ($e = $stmt_email->fetch()) {
            $candidat_email = $e['email'];
            $_SESSION['user_email'] = $candidat_email; 
        }
    }
    
    $sql = "INSERT INTO candidatures (id_stage, id_candidat, statut) VALUES (?, ?, 'En attente')";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([$stage_id, $candidat_id]);

    if ($success) {
        
        if ($candidat_email) {
            $subject = "Confirmation de candidature pour le stage : " . htmlspecialchars($stage_titre);
            $body_html = "
                <p>Bonjour **{$candidat_prenom}** ,</p>
                <p>Nous vous confirmons la bonne réception de votre candidature pour l'offre de stage : <strong>" . htmlspecialchars($stage_titre) . "</strong>.</p>
                <p>Votre dossier est actuellement en cours d'examen avec le statut 'En attente'.</p>
                <p>Nous vous tiendrons informé de l'évolution de votre candidature via le Tableau de Bord Candidat.</p>
                <p>Cordialement,<br>L'équipe Tanit Stage</p>
            ";
            $body_alt = "Bonjour {$candidat_prenom}, Votre candidature pour le stage '" . htmlspecialchars($stage_titre) . "' est bien enregistrée et en cours d'examen.";
            
            if (envoyerEmailCandidat($candidat_email, $candidat_prenom, $subject, $body_html, $body_alt)) {
                 $_SESSION['stage_succes'] = "Votre candidature pour **" . htmlspecialchars($stage_titre) . "** a été soumise avec succès. Un e-mail de confirmation vous a été envoyé.";
            } else {
                 $_SESSION['stage_succes'] = "Votre candidature pour **" . htmlspecialchars($stage_titre) . "** a été soumise avec succès (Echec de l'envoi de l'e-mail de confirmation).";
            }
        } else {
             $_SESSION['stage_succes'] = "Votre candidature pour **" . htmlspecialchars($stage_titre) . "** a été soumise avec succès.";
        }
        
    } else {
        $_SESSION['stage_erreur'] = "Une erreur inattendue est survenue lors de l'enregistrement de la candidature.";
    }

} catch (\PDOException $e) {
    if ($e->getCode() == '23000') {
        $_SESSION['stage_erreur'] = "Vous avez déjà postulé à cette offre de stage. Statut: Vérifiez 'Mes Candidatures'.";
    } else {
        $_SESSION['stage_erreur'] = "Erreur de base de données : Impossible de postuler. " . $e->getMessage();
    }
}

header('Location: candidat_dashboard.php?page=mes_candidatures');
exit;
?>