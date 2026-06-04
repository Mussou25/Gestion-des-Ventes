<?php
session_start();
require_once 'config/db.php';


if (isset($_SESSION['connexion_id'])) {
    $stmt = $pdo->prepare("UPDATE connexions SET date_deconnexion = NOW() WHERE id = ?");
    $stmt->execute([$_SESSION['connexion_id']]);
}


session_destroy();

header("Location: login.php?succes=" . urlencode("Vous avez été déconnecté avec succès."));
exit();
