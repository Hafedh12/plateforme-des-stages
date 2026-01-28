<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['stage_erreur'] = "ID de stage manquant ou invalide pour la modification.";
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
    
    $admin_name = "Administrateur";
    
    $stmt = $pdo->prepare('
        SELECT id_stage, titre, description, domaine, duree 
        FROM stages 
        WHERE id_stage = ? AND id_admin = ?
    ');
    $stmt->execute([$stage_id, $admin_id_session]);
    $stage = $stmt->fetch();

    if (!$stage) {
        $_SESSION['stage_erreur'] = "Offre de stage non trouvée ou non autorisée pour la modification.";
        header('Location: admin_dashboard.php?page=dashboard');
        exit;
    }
    
    $message = '';
    $message_type = '';
    if (isset($_SESSION['modif_erreur'])) {
        $message = $_SESSION['modif_erreur'];
        $message_type = 'danger';
        unset($_SESSION['modif_erreur']);
    }

} catch (\PDOException $e) {
    $_SESSION['stage_erreur'] = "Erreur de base de données lors du chargement de l'offre.";
    header('Location: admin_dashboard.php?page=dashboard');
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Stage | <?= htmlspecialchars($stage['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f0f2f5; padding-top: 75px; }
        .sidebar { position: fixed; top: 75px; left: 0; bottom: 0; width: 250px; background-color: #2d3238ff; color: white; padding: 20px; z-index: 1000; }
        .content-area { margin-left: 250px; padding: 20px; }
        .nav-link { color: rgba(255, 255, 255, 0.75); }
        .edit-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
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
    <h4 class="text-info fw-bold"><i class="bi bi-person-circle me-2"></i> Bienvenue</h4>
    <p class="lead mb-3"><?= $admin_name ?></p>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php?page=dashboard"><i class="bi bi-grid-fill me-2"></i> Aperçu Général</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php?page=ajouter_stage"><i class="bi bi-plus-circle-fill me-2"></i> Ajouter un Stage</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php?page=candidatures"><i class="bi bi-inbox-fill me-2"></i> Gérer les Candidatures</a></li>
        <li class="nav-item mt-3 pt-3 border-top border-secondary"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-power me-2"></i> Déconnexion</a></li>
    </ul>
</div>

<div class="content-area">

    <h1 class="mb-4 text-dark fw-light">Modification du Stage</h1>
    
    <a href="stage_details.php?id=<?= $stage_id ?>" class="btn btn-secondary mb-4">
        <i class="bi bi-arrow-left me-2"></i> Annuler et Retourner au Détail
    </a>
    
    <?php if ($message): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="edit-card">
        <h2 class="text-warning fw-bold mb-4 border-bottom pb-2">
            <i class="bi bi-pencil-square me-2"></i> Éditer : <?= htmlspecialchars($stage['titre']) ?>
        </h2>
        
        <form action="stage_modifier_traitement.php" method="POST">
            
            <input type="hidden" name="id_stage" value="<?= $stage['id_stage'] ?>">
            
            <div class="mb-3">
                <label for="titre" class="form-label">Titre du Stage *</label>
                <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($stage['titre']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="domaine" class="form-label">Domaine *</label>
                <input type="text" class="form-control" id="domaine" name="domaine" value="<?= htmlspecialchars($stage['domaine']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="duree" class="form-label">Durée *</label>
                <input type="text" class="form-control" id="duree" name="duree" value="<?= htmlspecialchars($stage['duree']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description Détaillée du Stage *</label>
                <textarea class="form-control" id="description" name="description" rows="7" required><?= htmlspecialchars($stage['description']) ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-warning btn-lg mt-3">
                <i class="bi bi-check-circle-fill me-2"></i> Enregistrer les Modifications
            </button>
            <a href="stage_details.php?id=<?= $stage_id ?>" class="btn btn-outline-secondary btn-lg mt-3 ms-2">Annuler</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>