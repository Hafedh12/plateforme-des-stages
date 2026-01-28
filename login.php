<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=tanitstage;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (!$email || !$mot_de_passe) {
        $_SESSION['login_erreur'] = "Veuillez entrer votre email et mot de passe.";
        header("Location: index.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT id_admin, mot_de_passe FROM administrateurs WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin) {
        if ($admin['mot_de_passe'] === $mot_de_passe) {
            $_SESSION['user_logged_in'] = true; 
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_type'] = 'admin';
            $_SESSION['user_id'] = $admin['id_admin'];

            header("Location: admin_dashboard.php");
            exit;
        } else {
            $_SESSION['login_erreur'] = "Mot de passe incorrect.";
            header("Location: index.php");
            exit;
        }
    }

    $stmt = $pdo->prepare("SELECT id_candidat, mot_de_passe FROM candidats WHERE email = ?");
    $stmt->execute([$email]);
    $candidat = $stmt->fetch();

    if ($candidat) {
        if ($candidat['mot_de_passe'] === $mot_de_passe) {
            $_SESSION['user_logged_in'] = true; 
            $_SESSION['candidat_logged_in'] = true;
            $_SESSION['user_type'] = 'candidat';
            $_SESSION['user_id'] = $candidat['id_candidat'];

            header("Location: candidat_dashboard.php");
            exit;
        } else {
            $_SESSION['login_erreur'] = "Mot de passe incorrect.";
            header("Location: index.php");
            exit;
        }
    }

    $_SESSION['login_erreur'] = "Adresse email introuvable.";
    header("Location: index.php");
    exit;

} else {
    header("Location: index.php");
    exit;
}
?>
