<?php
session_start();

// 1. VÉRIFICATION DE LA CONNEXION ADMIN
// MODIFICATION CLÉ : Utiliser $_SESSION['user_logged_in'] et $_SESSION['user_type']
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Gestion des messages de session (Succès/Erreur d'ajout/suppression de stage)
$message = '';
$message_type = '';

if (isset($_SESSION['stage_succes'])) {
    $message = $_SESSION['stage_succes'];
    $message_type = 'success';
    unset($_SESSION['stage_succes']);
} elseif (isset($_SESSION['stage_erreur'])) {
    $message = $_SESSION['stage_erreur'];
    $message_type = 'danger';
    unset($_SESSION['stage_erreur']);
}
// Ajout de la gestion des messages de statut de candidature
if (isset($_SESSION['statut_succes'])) {
    $message = $_SESSION['statut_succes'];
    $message_type = 'success';
    unset($_SESSION['statut_succes']);
} elseif (isset($_SESSION['statut_erreur'])) {
    $message = $_SESSION['statut_erreur'];
    $message_type = 'danger';
    unset($_SESSION['statut_erreur']);
}


// 2. CONNEXION À LA BASE DE DONNÉES ET RÉCUPÉRATION DU NOM DE L'ADMIN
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
     
     // Récupération des informations de l'admin pour la personnalisation
     $admin_id = $_SESSION['user_id'];
     $stmt = $pdo->prepare('SELECT prenom FROM administrateurs WHERE id_admin = ?');
     $stmt->execute([$admin_id]);
     $admin_info = $stmt->fetch();
     $admin_name = $admin_info ? $admin_info['prenom'] : 'Administrateur';

} catch (\PDOException $e) {
     $admin_name = 'Administrateur';
     // En mode production, on loggerait l'erreur
}

// Variables pour déterminer quelle section est active
$section = $_GET['page'] ?? 'dashboard';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TanitJob Stages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background-color: #f0f2f5; 
            padding-top: 75px; 
        }
        .sidebar {
            position: fixed;
            top: 75px; 
            left: 0;
            bottom: 0;
            width: 250px;
            background-color: #2d3238ff; 
            color: white;
            padding: 20px;
            z-index: 1000;
        }
        .content-area {
            margin-left: 250px; 
            padding: 20px;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #0d6efd; 
            color: white;
        }
        .sidebar-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .section-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bolder fs-4 text-info ms-4" href="admin_dashboard.php">
            <i class="bi bi-gear-fill me-2"></i> ADMIN DASHBOARD
        </a> 
        
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="btn btn-outline-danger me-3" href="logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="sidebar">
    <div class="sidebar-header">
        <h4 class="text-info fw-bold mb-1">
             <i class="bi bi-person-circle me-2"></i> Bienvenue
        </h4>
        <p class="lead mb-0"><?= htmlspecialchars($admin_name) ?></p>
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= $section == 'dashboard' ? 'active' : '' ?>" href="admin_dashboard.php?page=dashboard">
                <i class="bi bi-grid-fill me-2"></i> Aperçu Général
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $section == 'ajouter_stage' ? 'active' : '' ?>" href="admin_dashboard.php?page=ajouter_stage">
                <i class="bi bi-plus-circle-fill me-2"></i> Ajouter un Stage
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $section == 'candidatures' || $section == 'candidatures_stage' ? 'active' : '' ?>" href="admin_dashboard.php?page=candidatures">
                <i class="bi bi-inbox-fill me-2"></i> Gérer les Candidatures
            </a>
        </li>
        <li class="nav-item mt-3 pt-3 border-top border-secondary">
             <a class="nav-link text-danger" href="logout.php">
                <i class="bi bi-power me-2"></i> Déconnexion
            </a>
        </li>
    </ul>
</div>

<div class="content-area">
    
    <h1 class="mb-4 text-dark fw-light">
        Tableau de Bord Administrateur
    </h1>
    
    <?php if ($message): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="section-card">
        <?php
        // Affichage du contenu en fonction de la variable $section
        switch ($section) {
            case 'ajouter_stage':
                ?>
                <h2 class="text-primary fw-bold mb-4 border-bottom pb-2">Ajouter une Nouvelle Offre de Stage</h2>
                
                <form action="ajouter_stage_traitement.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre du Stage *</label>
                        <input type="text" class="form-control" id="titre" name="titre" required>
                    </div>

                    <div class="mb-3">
                        <label for="domaine" class="form-label">Domaine (Ex: Développement Web, Finance, RH) *</label>
                        <input type="text" class="form-control" id="domaine" name="domaine" required>
                    </div>

                    <div class="mb-3">
                        <label for="duree" class="form-label">Durée (Ex: 3 mois, 6 mois) *</label>
                        <input type="text" class="form-control" id="duree" name="duree" placeholder="Ex: 6 mois" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description Détaillée du Stage *</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg mt-3">
                        <i class="bi bi-send-fill me-2"></i> Publier l'Offre de Stage
                    </button>
                </form>
                <?php
                break;
            
            case 'candidatures_stage':
                // NOUVEAU CASE : Affiche les candidatures pour un stage spécifique
                include 'admin_candidature_gestion.php';
                break;
                
            case 'candidatures':
                // Ceci pourrait être un aperçu général
                echo '<h2 class="text-primary fw-bold mb-4 border-bottom pb-2">Aperçu Général des Candidatures</h2>';
                echo '<div class="alert alert-info">Veuillez utiliser le bouton **"Candidats"** à côté de chaque offre dans l\'onglet **"Aperçu Général"** pour voir et gérer les postulants spécifiques à ce stage.</div>';
                break;
                
            case 'dashboard':
            default:
                ?>
                <h2 class="text-primary fw-bold mb-4 border-bottom pb-2">Aperçu Général des Offres</h2>
                <p>Bienvenue, <?= htmlspecialchars($admin_name) ?>. Gérez vos stages publiés ci-dessous :</p>
                
                <h3 class="mt-4 mb-3 text-dark">Vos Offres de Stage Récemment Publiées</h3>
                <hr>

                <?php
                // 3. RÉCUPÉRATION ET AFFICHAGE DES STAGES DE CET ADMINISTRATEUR EN CARTES DE GESTION
                try {
                    // Limiter à 10 stages par défaut pour ne pas surcharger la page
                    $stmt_stages = $pdo->prepare('SELECT id_stage, titre, domaine, duree, date_publication, description FROM stages WHERE id_admin = ? ORDER BY date_publication DESC LIMIT 10');
                    $stmt_stages->execute([$admin_id]);
                    $admin_stages = $stmt_stages->fetchAll();
                    
                    if (empty($admin_stages)):
                        echo '<div class="alert alert-warning">Vous n\'avez pas encore publié d\'offre de stage. Utilisez le menu à gauche pour en ajouter une.</div>';
                    else:
                        echo '<div class="row">';
                        foreach ($admin_stages as $stage):
                        ?>
                            <div class="col-lg-6 col-md-12">
                                <div class="card bg-light mb-3 shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary fw-bold"><?= htmlspecialchars($stage['titre']) ?></h5>
                                        
                                        <p class="mb-2 small text-muted">
                                            Publié le <?= date('d/m/Y', strtotime($stage['date_publication'])) ?>
                                        </p>
                                        
                                        <p class="mb-2">
                                            <span class="badge bg-secondary me-2">
                                                <i class="bi bi-tag-fill me-1"></i> <?= htmlspecialchars($stage['domaine']) ?>
                                            </span>
                                            <span class="badge bg-dark">
                                                <i class="bi bi-clock-fill me-1"></i> <?= htmlspecialchars($stage['duree']) ?>
                                            </span>
                                        </p>
                                        
                                        <p class="small text-truncate" style="max-height: 40px; opacity: 0.8;">
                                            <?= htmlspecialchars($stage['description']) ?>
                                        </p>
                                        
                                        <div class="mt-3">
                                            <a href="stage_details.php?id=<?= $stage['id_stage'] ?>" class="btn btn-sm btn-outline-info me-1" title="Voir les détails complets du stage">
                                                <i class="bi bi-search"></i> Détails
                                            </a>
                                            
                                            <a href="admin_dashboard.php?page=candidatures_stage&id=<?= $stage['id_stage'] ?>" class="btn btn-sm btn-outline-success me-1" title="Gérer les candidatures reçues">
                                                <i class="bi bi-inbox"></i> Candidats
                                            </a>
                                            <a href="stage_modifier.php?id=<?= $stage['id_stage'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Modifier l'offre">
                                                <i class="bi bi-pencil-square"></i> Modifier
                                            </a>
                                            <a href="stage_supprimer.php?id=<?= $stage['id_stage'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')" title="Supprimer l'offre">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endforeach;
                        echo '</div>'; // Fermeture du row
                    endif;

                } catch (\PDOException $e) {
                    echo '<div class="alert alert-danger">Erreur lors de la récupération des stages : ' . $e->getMessage() . '</div>';
                }
                
                break; // Fin du case 'dashboard'
        }
        ?>
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>