<?php
session_start();
require 'mailer_config.php'; 

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'admin') {
    $_SESSION['statut_erreur'] = "Accès non autorisé.";
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['statut_erreur'] = "Requête invalide.";
    header('Location: admin_dashboard.php');
    exit;
}

$id_candidature = filter_input(INPUT_POST, 'id_candidature', FILTER_VALIDATE_INT);
$nouveau_statut = $_POST['nouveau_statut'] ?? '';
$id_stage_retour = filter_input(INPUT_POST, 'id_stage', FILTER_VALIDATE_INT);

$statuts_valides = ['Présélectionnée', 'Refusée', 'Acceptée', 'En attente'];

if (!$id_candidature || !$id_stage_retour || !in_array($nouveau_statut, $statuts_valides)) {
    $_SESSION['statut_erreur'] = "Données de modification de statut manquantes ou invalides.";
    header('Location: admin_dashboard.php');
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
    
    $stmt_infos = $pdo->prepare('
        SELECT 
            d.email, d.prenom, 
            s.titre 
        FROM candidatures c
        JOIN candidats d ON c.id_candidat = d.id_candidat
        JOIN stages s ON c.id_stage = s.id_stage
        WHERE c.id_candidature = ?
    ');
    $stmt_infos->execute([$id_candidature]);
    $candidat_info = $stmt_infos->fetch();

    if (!$candidat_info) {
        throw new Exception("Impossible de trouver la candidature ou les informations associées.");
    }
    
    $candidat_email = $candidat_info['email'];
    $candidat_prenom = htmlspecialchars($candidat_info['prenom']);
    $stage_titre = htmlspecialchars($candidat_info['titre']);
    
    $stmt_update = $pdo->prepare('UPDATE candidatures SET statut = ? WHERE id_candidature = ?');
    $stmt_update->execute([$nouveau_statut, $id_candidature]);
    
    $subject = "[Tanit Stage] Mise à jour de votre candidature - {$stage_titre}";
    $body_alt = "Le statut de votre candidature pour le stage '{$stage_titre}' a été mis à jour à : {$nouveau_statut}.";
    $couleur_statut = 'blue';

    switch ($nouveau_statut) {
        case 'Présélectionnée':
            $message_detail = "Félicitations ! Votre profil pour le stage **{$stage_titre}** a été présélectionné. Un membre de notre équipe vous contactera bientôt pour les prochaines étapes (entretien, test, etc.).";
            $couleur_statut = '#007bff'; 
            break;
        case 'Acceptée':
            $message_detail = "Excellente nouvelle ! Votre candidature pour le stage **{$stage_titre}** a été **ACCEPTÉE**. Veuillez prendre contact avec nous dans les plus brefs délais pour finaliser votre convention.";
            $couleur_statut = '#28a745'; 
            break;
        case 'Refusée':
            $message_detail = "Nous vous remercions de l'intérêt que vous avez porté à notre offre **{$stage_titre}**. Malheureusement, nous n'avons pas pu retenir votre candidature pour cette fois. Nous vous souhaitons plein succès dans vos recherches.";
            $couleur_statut = '#dc3545'; 
            break;
        case 'En attente':
        default:
            $message_detail = "Le statut de votre candidature pour le stage **{$stage_titre}** a été remis à 'En attente'. Nous vous informerons dès qu'une décision sera prise.";
            $couleur_statut = '#ffc107'; 
            break;
    }

    $body_html = "
        <p>Bonjour **{$candidat_prenom}** ,</p>
        <p style='padding: 10px; border-left: 5px solid {$couleur_statut}; background-color: #f8f9fa;'>
            **Statut de votre candidature : <span style='color: {$couleur_statut}; font-weight: bold;'>{$nouveau_statut}</span>**
        </p>
        <p>{$message_detail}</p>
        <p>Cordialement,<br>L'équipe Tanit Stage</p>
    ";

    $email_succes = false;
    if (envoyerEmailCandidat($candidat_email, $candidat_prenom, $subject, $body_html, $body_alt)) {
        $email_succes = true;
    }
    
    $message_base = "Le statut de la candidature a été mis à jour à **" . htmlspecialchars($nouveau_statut) . "**.";
    if ($email_succes) {
        $_SESSION['statut_succes'] = $message_base . " L'e-mail de notification a été envoyé.";
    } else {
        $_SESSION['statut_succes'] = $message_base . " **ATTENTION :** L'envoi de l'e-mail a échoué (vérifiez votre configuration SMTP).";
    }
    
    header('Location: admin_dashboard.php?page=candidatures_stage&id=' . $id_stage_retour);
    exit;

} catch (\PDOException $e) {
    $_SESSION['statut_erreur'] = "Erreur lors de la modification du statut : " . $e->getMessage();
    
    $redirect_url = $id_stage_retour ? 
        'admin_dashboard.php?page=candidatures_stage&id=' . $id_stage_retour : 
        'admin_dashboard.php';
        
    header('Location: ' . $redirect_url);
    exit;
} catch (Exception $e) {
     $_SESSION['statut_erreur'] = "Erreur critique : " . $e->getMessage();
     header('Location: admin_dashboard.php?page=candidatures_stage&id=' . $id_stage_retour);
     exit;
}
?>