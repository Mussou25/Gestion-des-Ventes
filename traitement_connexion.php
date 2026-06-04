<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$email     = trim($_POST['email'] ?? '');
$password  = $_POST['motdepasse'] ?? '';


if (empty($email) || empty($password)) {
    header("Location: login.php?erreur=" . urlencode("Veuillez remplir tous les champs."));
    exit();
}


$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$utilisateur = $stmt->fetch();

if (!$utilisateur || !password_verify($password, $utilisateur['mot_de_passe'])) {
    header("Location: login.php?erreur=" . urlencode("Email ou mot de passe incorrect."));
    exit();
}


$_SESSION['utilisateur_id']     = $utilisateur['id'];
$_SESSION['utilisateur_nom']    = $utilisateur['nom'];
$_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
$_SESSION['utilisateur_email']  = $utilisateur['email'];
$_SESSION['utilisateur_role']   = $utilisateur['role'];


$stmt2 = $pdo->prepare("INSERT INTO connexions (utilisateur_id, date_connexion) VALUES (?, NOW())");
$stmt2->execute([$utilisateur['id']]);
$_SESSION['connexion_id'] = $pdo->lastInsertId();

header("Location: accueil.php");
exit();
