<?php
session_start(); // Démarrer la session

// Connexion à la base de données
$host = 'localhost';
$db   = 'tanitstage'; 
$user = 'root';        
$pass = '';            
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Erreur de connexion à la base de données: " . $e->getMessage());
}

$cv_path_to_save = NULL; // Chemin du CV à enregistrer

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération et nettoyage des données
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $prenom = htmlspecialchars($_POST['prenom'] ?? '');
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    
    if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
        $_SESSION['inscription_erreur'] = "Veuillez remplir tous les champs obligatoires.";
        header('Location: index.php');
        exit;
    }

    // Gestion du CV
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_name = $_FILES['cv']['tmp_name'];
        $file_name = $_FILES['cv']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['pdf', 'doc', 'docx'];

        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['inscription_erreur'] = "Le CV doit être au format PDF, DOC ou DOCX.";
            header('Location: index.php');
            exit;
        }

        $upload_dir = 'uploads/cvs/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true); 
        }

        $nom_cv_unique = uniqid() . '_' . str_replace(' ', '_', $nom) . '_' . str_replace(' ', '_', $prenom) . '.' . $file_ext;
        $destination = $upload_dir . $nom_cv_unique;

        if (!move_uploaded_file($file_tmp_name, $destination)) {
            $_SESSION['inscription_erreur'] = "Erreur lors du téléversement du CV.";
            header('Location: index.php');
            exit;
        }

        $cv_path_to_save = $destination; 
        
    } else {
        $_SESSION['inscription_erreur'] = "Veuillez téléverser votre CV.";
        header('Location: index.php');
        exit;
    }

    try {
        // Vérification si l'email existe déjà
        $stmt_check = $pdo->prepare('SELECT COUNT(*) FROM candidats WHERE email = ?');
        $stmt_check->execute([$email]);
        if ($stmt_check->fetchColumn() > 0) {
            if ($cv_path_to_save && file_exists($cv_path_to_save)) {
                unlink($cv_path_to_save);
            }
            $_SESSION['inscription_erreur'] = "Cet email est déjà utilisé.";
            header('Location: index.php');
            exit;
        }

        // Insertion du candidat
        $mdp_a_enregistrer = $mot_de_passe; 
        $stmt = $pdo->prepare('
            INSERT INTO candidats (nom, prenom, telephone, email, mot_de_passe, cv_path) 
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$nom, $prenom, $telephone, $email, $mdp_a_enregistrer, $cv_path_to_save]);
        
        // Création de la session candidat
        $_SESSION['candidat_logged_in'] = true;
        $_SESSION['user_type'] = 'candidat';
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_prenom'] = $prenom;
        $_SESSION['inscription_succes'] = "Inscription réussie ! Bienvenue, {$prenom}.";
        
        header('Location: index.php'); 
        exit;

    } catch (\PDOException $e) {
        if ($cv_path_to_save && file_exists($cv_path_to_save)) {
            unlink($cv_path_to_save);
        }
        $_SESSION['inscription_erreur'] = "Erreur de base de données : " . $e->getMessage();
        header('Location: index.php');
        exit;
    }
} else {
    // Redirection si accès direct sans POST
    header('Location: index.php');
    exit;
}
?>
