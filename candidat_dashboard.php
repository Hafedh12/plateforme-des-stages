<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'candidat') {
    header('Location: index.php');
    exit;
}

$candidat_id = $_SESSION['user_id'];
$candidat_name = $_SESSION['user_prenom'] ?? 'Candidat'; 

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
    $stages_erreur = "Impossible de se connecter à la base de données pour charger les offres.";
}

$section = $_GET['page'] ?? 'offres'; 

$stages = [];
$candidatures_postulees = []; 

if ($section === 'offres' || $section === 'dashboard') {
    try {
        $stmt_stages = $pdo->query('SELECT id_stage, titre, domaine, duree, description, date_publication FROM stages ORDER BY date_publication DESC');
        $stages = $stmt_stages->fetchAll();

        $stmt_candidatures = $pdo->prepare('SELECT id_stage, statut FROM candidatures WHERE id_candidat = ?');
        $stmt_candidatures->execute([$candidat_id]);
        
        foreach ($stmt_candidatures->fetchAll() as $c) {
            $candidatures_postulees[$c['id_stage']] = $c['statut'];
        }
        
    } catch (\PDOException $e) {
        $stages_erreur = "Impossible de charger les offres de stages ou les statuts.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidat Dashboard | Stages</title>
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
        .stage-card {
            transition: transform 0.2s;
        }
        .stage-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bolder fs-4 text-info ms-4" href="candidat_dashboard.php">
            <i class="bi bi-person-workspace me-2"></i> CANDIDAT DASHBOARD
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
        <p class="lead mb-0"><?= htmlspecialchars($candidat_name) ?></p>
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= $section == 'offres' || $section == 'dashboard' ? 'active' : '' ?>" href="candidat_dashboard.php?page=offres">
                <i class="bi bi-briefcase-fill me-2"></i> Offres de Stages
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $section == 'mes_candidatures' ? 'active' : '' ?>" href="candidat_dashboard.php?page=mes_candidatures">
                <i class="bi bi-send-check-fill me-2"></i> Mes Candidatures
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
        Tableau de Bord Candidat
    </h1>
    
    <?php if ($message): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="section-card">
        <?php
        switch ($section) {
            case 'mes_candidatures':
                include 'candidature_candidat_list.php'; 
                break;
                
            case 'offres':
            default:
                ?>
                <h2 class="text-primary fw-bold mb-4 border-bottom pb-2">📢 Toutes les Offres de Stages Disponibles</h2>
                
                <?php
                if (isset($stages_erreur)):
                    echo '<div class="alert alert-danger">' . $stages_erreur . '</div>';
                else:
                    if (empty($stages)):
                        echo '<div class="alert alert-info">Aucune offre de stage n\'est disponible pour le moment.</div>';
                    else:
                        echo '<div class="row">';
                        foreach ($stages as $stage):
                            
                            $statut_candidature = $candidatures_postulees[$stage['id_stage']] ?? null;

                            $btn_text = 'Postuler';
                            $btn_class = 'btn-success';
                            $btn_disabled = '';
                            $btn_url = 'candidat_postuler.php?stage_id=' . $stage['id_stage']; 

                            if ($statut_candidature !== null) {
                                $btn_url = 'candidat_dashboard.php?page=mes_candidatures'; 
                                $btn_disabled = 'disabled'; 
                                
                                switch ($statut_candidature) {
                                    case 'Acceptée':
                                        $btn_text = 'Statut: Acceptée';
                                        $btn_class = 'btn-primary';
                                        break;
                                    
                                    case 'Présélectionnée':
                                        $btn_text = 'Statut: Présélectionnée';
                                        $btn_class = 'btn-info text-dark'; 
                                        break; 
                                    
                                    case 'Refusée':
                                        $btn_text = 'Statut: Refusée';
                                        $btn_class = 'btn-danger';
                                        break;
                                        
                                    case 'En attente':
                                    default:
                                        $btn_text = 'Statut: En attente';
                                        $btn_class = 'btn-warning text-dark';
                                        break;
                                }
                            }
                        ?>
                            <div class="col-lg-6 col-md-12">
                                <div class="card bg-light mb-3 stage-card shadow-sm">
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
                                            <a href="candidat_stage_details.php?id=<?= $stage['id_stage'] ?>" class="btn btn-sm btn-outline-info me-2" title="Voir les détails complets du stage">
                                                <i class="bi bi-search"></i> Détails
                                            </a>
                                            <a href="<?= $btn_url ?>" class="btn btn-sm <?= $btn_class ?> <?= $btn_disabled ?>" title="Action de candidature">
                                                <i class="bi bi-send-fill me-1"></i> <?= $btn_text ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endforeach;
                        echo '</div>'; 
                    endif;
                endif; 
                
                break; 
        }
        ?>
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>