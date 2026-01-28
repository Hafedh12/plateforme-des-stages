<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'candidat') {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['stage_erreur'] = "ID de stage manquant ou invalide.";
    header('Location: candidat_dashboard.php?page=offres');
    exit;
}

$stage_id = (int)$_GET['id'];
$candidat_name = $_SESSION['user_prenom'] ?? 'Candidat'; 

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

    $stmt = $pdo->prepare('
        SELECT id_stage, titre, description, domaine, duree, date_publication 
        FROM stages 
        WHERE id_stage = ?
    ');
    $stmt->execute([$stage_id]);
    $stage = $stmt->fetch();

    if (!$stage) {
        $_SESSION['stage_erreur'] = "Offre de stage introuvable.";
        header('Location: candidat_dashboard.php?page=offres');
        exit;
    }
    
    $deja_postule = false;

} catch (\PDOException $e) {
    $_SESSION['stage_erreur'] = "Erreur de base de données : impossible de charger les détails.";
    header('Location: candidat_dashboard.php?page=offres');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Stage | <?= htmlspecialchars($stage['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body { background-color: #f0f2f5; padding-top: 75px; }
        .sidebar { position: fixed; top: 75px; left: 0; bottom: 0; width: 250px; background-color: #2d3238ff; color: white; padding: 20px; z-index: 1000; }
        .content-area { margin-left: 250px; padding: 20px; }
        .details-card {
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
            <a class="nav-link active" href="candidat_dashboard.php?page=offres">
                <i class="bi bi-briefcase-fill me-2"></i> Offres de Stages
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="candidat_dashboard.php?page=mes_candidatures">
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

    <h1 class="mb-4">Détails de l'Offre</h1>

    <a href="candidat_dashboard.php?page=offres" class="btn btn-secondary mb-4">
        <i class="bi bi-arrow-left me-2"></i> Retour aux Offres
    </a>

    <div class="details-card">

        <h2 class="text-primary fw-bold mb-4">
            <i class="bi bi-file-text-fill me-2"></i> <?= htmlspecialchars($stage['titre']) ?>
        </h2>

        <hr>

        <div class="row mb-4">
            <div class="col-md-6">
                <p class="lead">
                    <i class="bi bi-tag-fill me-2 text-info"></i>
                    <strong>Domaine :</strong> <?= htmlspecialchars($stage['domaine']) ?>
                </p>
            </div>
            <div class="col-md-6">
                <p class="lead">
                    <i class="bi bi-clock-fill me-2 text-info"></i>
                    <strong>Durée :</strong> <?= htmlspecialchars($stage['duree']) ?>
                </p>
            </div>
        </div>

        <p class="text-muted small mb-4">
            Publié le : <?= date('d/m/Y à H:i', strtotime($stage['date_publication'])) ?>
        </p>

        <h3 class="mt-4 mb-3 border-bottom pb-2">Description Complète du Stage</h3>
        <div class="bg-light p-3 rounded">
            <p style="white-space: pre-wrap;"><?= htmlspecialchars($stage['description']) ?></p>
        </div>

        <hr class="mt-5">

        <h3 class="mb-3">Action</h3>
        <div>
            <?php if ($deja_postule): ?>
                <button class="btn btn-success btn-lg" disabled>
                     <i class="bi bi-check-circle-fill me-2"></i> Déjà Postulé
                </button>
                <a href="candidat_dashboard.php?page=mes_candidatures" class="btn btn-outline-primary btn-lg ms-2">
                     <i class="bi bi-inbox-fill me-2"></i> Voir mes Candidatures
                </a>
            <?php else: ?>
                <a href="candidat_postuler.php?stage_id=<?= $stage['id_stage'] ?>" class="btn btn-success btn-lg">
                    <i class="bi bi-send-fill me-2"></i> Postuler à cette Offre
                </a>
            <?php endif; ?>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>