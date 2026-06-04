<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: inscription.php");
    exit();
}

$nom          = trim($_POST['nom'] ?? '');
$prenom       = trim($_POST['prenom'] ?? '');
$email        = trim($_POST['email'] ?? '');
$telephone    = trim($_POST['telephone'] ?? '');
$adresse      = trim($_POST['adresse'] ?? '');
$mot_de_passe = $_POST['mot_de_passe'] ?? '';
$confirmer    = $_POST['confirmer_mdp'] ?? '';


$_SESSION['form_data'] = compact('nom', 'prenom', 'email', 'telephone', 'adresse');

function redirect_erreur($msg) {
    header("Location: inscription.php?erreur=" . urlencode($msg));
    exit();
}

if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
    redirect_erreur("Veuillez remplir tous les champs obligatoires (*).");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_erreur("L'adresse e-mail n'est pas valide.");
}

if (strlen($mot_de_passe) < 6) {
    redirect_erreur("Le mot de passe doit contenir au moins 6 caractères.");
}

if ($mot_de_passe !== $confirmer) {
    redirect_erreur("Les mots de passe ne correspondent pas.");
}

$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    redirect_erreur("Un compte existe déjà avec cette adresse e-mail.");
}

$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, telephone, adresse, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$nom, $prenom, $email, $telephone, $adresse, $hash]);

unset($_SESSION['form_data']);

header("Location: login.php?succes=" . urlencode("Inscription réussie ! Connectez-vous maintenant."));
exit();
