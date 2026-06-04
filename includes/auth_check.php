<?php
session_start();

if (!isset($_SESSION['utilisateur_id']) || empty($_SESSION['utilisateur_id'])) {
    header("Location: login.php");
    exit();
}
