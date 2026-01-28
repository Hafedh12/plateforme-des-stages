<?php
session_start(); // Démarrer la session

// Gestion des messages de session et contrôle d'ouverture des modales
$message = '';
$message_type = '';
$show_modal = false;
$target_modal_id = '';

if (isset($_SESSION['inscription_succes'])) {
    $message = $_SESSION['inscription_succes'];
    $message_type = 'success';
    unset($_SESSION['inscription_succes']);
} elseif (isset($_SESSION['inscription_erreur'])) {
    $message = $_SESSION['inscription_erreur'];
    $message_type = 'danger';
    $target_modal_id = 'inscriptionModal';
    unset($_SESSION['inscription_erreur']);
}

if (isset($_SESSION['login_redirection'])) {
    $message = $_SESSION['login_redirection'];
    $message_type = 'success';
    $target_modal_id = 'loginModal';
    unset($_SESSION['login_redirection']);
}

if (isset($_SESSION['login_erreur'])) {
    $message = $_SESSION['login_erreur'];
    $message_type = 'danger';
    $target_modal_id = 'loginModal';
    unset($_SESSION['login_erreur']);
}

if ($target_modal_id !== '') {
    $show_modal = true;
}

// Connexion à la base de données (PDO)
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
     // Gestion de l'erreur BDD
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TanitJob Stages | Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f0f2f5; padding-top: 60px; }
        .hero-section { background-color: #2d3238ff; color: white; padding: 80px 0; margin-bottom: 30px; text-align: center; }
        .presentation-card { border: none; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05); background-color: white; border-radius: 12px; }
        #inscriptionModal .modal-dialog, #loginModal .modal-dialog { max-width: 500px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bolder fs-4 text-info" href="index.php">
            <i class="bi bi-briefcase-fill me-2"></i> TANIT STAGES
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white active" href="#">Accueil</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Offres de Stage</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">À Propos</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <button type="button" class="btn btn-outline-info me-2 fw-bold" data-bs-toggle="modal" data-bs-target="#inscriptionModal">S'inscrire</button>
                <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">Connexion</button>
            </div>
        </div>
    </div>
</nav>

<div class="hero-section">
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <h1 class="display-3 fw-bold mb-3 text-info">Lancez Votre Carrière !</h1>
        <p class="lead text-light">Des stages de haute qualité dans un environnement technique et innovant.</p>
        <a href="#" class="btn btn-lg btn-info mt-4 fw-bold">Voir les Opportunités <i class="bi bi-arrow-right"></i></a>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card presentation-card p-5 mb-5">
                <div class="card-body">
                    <h2 class="text-primary fw-bold mb-4 border-bottom pb-2">Qui Sommes-Nous ?</h2>
                    <p class="fs-5 text-dark">Notre société est un pionnier dans le domaine du développement Full-Stack et de l'Intelligence Artificielle en Tunisie. Nous proposons des stages réels avec un mentorat assuré par nos experts seniors.</p>
                    <div class="row mt-5 text-center g-4">
                        <div class="col-md-4">
                            <i class="bi bi-gear-wide-connected fs-1 text-success"></i>
                            <h3 class="text-dark mt-2">Technologie de Pointe</h3>
                            <p class="text-muted">Utilisez les frameworks et outils récents (MERN, Python, Cloud).</p>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-people-fill fs-1 text-success"></i>
                            <h3 class="text-dark mt-2">Culture d'Équipe</h3>
                            <p class="text-muted">Une équipe solidaire favorisant le partage de connaissances.</p>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-award-fill fs-1 text-success"></i>
                            <h3 class="text-dark mt-2">Expérience Valorisé</h3>
                            <p class="text-muted">Un stage reconnu comme tremplin vers un futur emploi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <p class="mb-0">&copy; 2025 TANIT Stages - Projet WEB HRICHI HAFEDH.</p>
</footer>

<div class="modal fade" id="inscriptionModal" tabindex="-1" aria-labelledby="inscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-bottom-0">
                <h5 class="modal-title fw-bold" id="inscriptionModalLabel"> Créez Votre Compte </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="candidat_inscription.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-bold">Nom *</label>
                        <input type="text" class="form-control form-control-lg" id="nom" name="nom" required>
                    </div>
                    <div class="mb-3">
                        <label for="prenom" class="form-label fw-bold">Prénom *</label>
                        <input type="text" class="form-control form-control-lg" id="prenom" name="prenom" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email *</label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label fw-bold">Mot de passe *</label>
                        <input type="password" class="form-control form-control-lg" id="mot_de_passe" name="mot_de_passe" required>
                    </div>
                    <div class="mb-3">
                        <label for="telephone" class="form-label fw-bold">Téléphone *</label>
                        <input type="text" class="form-control form-control-lg" id="telephone" name="telephone" required>
                    </div>
                    <div class="mb-4">
                        <label for="cv" class="form-label fw-bold">Téléverser votre CV (PDF, DOC/X) *</label>
                        <input class="form-control form-control-lg" type="file" id="cv" name="cv" accept=".pdf, .doc, .docx" required>
                        <div class="form-text">Formats acceptés : PDF, DOC, DOCX.</div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100 mt-2 fw-bold"><i class="bi bi-person-fill-add me-2"></i> S'inscrire maintenant</button>
                    <div class="text-center mt-3"><small>Déjà un compte ? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Connectez-vous ici</a></small></div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-bottom-0">
                <h5 class="modal-title fw-bold" id="loginModalLabel">Connexion Utilisateur</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label for="login_email" class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control form-control-lg" id="login_email" name="email" required>
                    </div>
                    <div class="mb-4">
                        <label for="login_password" class="form-label fw-bold">Mot de passe</label>
                        <input type="password" class="form-control form-control-lg" id="login_password" name="mot_de_passe" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-2 fw-bold"><i class="bi bi-box-arrow-in-right me-2"></i> Se Connecter</button>
                    <div class="text-center mt-3"><small>Pas encore de compte ? <a href="#" data-bs-toggle="modal" data-bs-target="#inscriptionModal">Inscrivez-vous ici</a></small></div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($show_modal): ?>
<script>
    var myModal = new bootstrap.Modal(document.getElementById('<?= $target_modal_id ?>'));
    myModal.show();
</script>
<?php endif; ?>

</body>
</html>
