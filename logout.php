<?php
session_start();

// 1. DÉTRUIRE TOUTES LES VARIABLES DE SESSION
// Ceci supprime toutes les données de session du tableau $_SESSION
$_SESSION = array();

// 2. DÉTRUIRE LA SESSION SUR LE SERVEUR
// Ceci détruit l'ID de session sur le serveur
session_destroy();

// 3. REDIRECTION VERS LA PAGE D'ACCUEIL
header('Location: index.php');
exit;
?>