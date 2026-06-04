<?php
define('DB_HOST', 'sql7.freesqldatabase.com');
define('DB_USER', 'sql7829331');
define('DB_PASS', 'XySTz2C9Zw');
define('DB_NAME', 'sql7829331');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4;port=3306",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("<div style='color:red; padding:20px; font-family:Arial;'>
        <h3>Erreur de connexion à la base de données</h3>
        <p>" . htmlspecialchars($e->getMessage()) . "</p>
        <p>Vérifiez vos paramètres dans <strong>config/db.php</strong></p>
    </div>");
}